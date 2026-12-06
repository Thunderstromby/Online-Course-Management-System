<?php

declare(strict_types=1);

use PrinsFrank\PdfParser\Document\Dictionary\Dictionary;
use PrinsFrank\PdfParser\Document\Dictionary\DictionaryValue\Array\ArrayValue;
use PrinsFrank\PdfParser\Document\Dictionary\DictionaryValue\Array\DictionaryArrayValue;
use PrinsFrank\PdfParser\Document\Dictionary\DictionaryValue\Name\NameValue;
use PrinsFrank\PdfParser\Document\Dictionary\DictionaryValue\Reference\ReferenceValue;
use PrinsFrank\PdfParser\Document\Dictionary\DictionaryValue\Reference\ReferenceValueArray;
use PrinsFrank\PdfParser\Document\Dictionary\DictionaryValue\TextString\NameObjectStringValue;
use PrinsFrank\PdfParser\Document\Object\ObjectItem;
use PrinsFrank\PdfParser\PdfParser;

require dirname(__DIR__).'/vendor/autoload.php';

$path = $argv[1] ?? '';
if ($path === '' || ! is_file($path) || filesize($path) === false || filesize($path) > 20 * 1024 * 1024) {
    exit(2);
}

try {
    $document = (new PdfParser)->parseFile($path, false);

    // A recovered xref table means the supplied structure was malformed. Reject
    // rather than silently accepting a repaired interpretation.
    if (str_contains($document->crossReferenceSource::class, 'Recovered')) {
        exit(3);
    }

    if ($document->getNumberOfPages() < 1) {
        exit(4);
    }

    $visited = [];
    $entries = 0;
    $decodedStreamBytes = 0;
    $walk = function (mixed $value, int $depth = 0, bool $actionContext = false) use (&$walk, &$visited, &$entries, &$decodedStreamBytes, $document): void {
        if (++$entries > 100000 || $depth > 128) {
            throw new RuntimeException('PDF object graph exceeds validation limits.');
        }

        if ($value instanceof ReferenceValue) {
            if (isset($visited[$value->objectNumber])) {
                return;
            }

            $visited[$value->objectNumber] = true;
            $object = $document->getObject($value->objectNumber);
            if (! $object instanceof ObjectItem) {
                throw new RuntimeException('PDF contains an unresolved object reference.');
            }
            $decodedStreamBytes += $object->getContent()->getSizeInBytes();
            if ($decodedStreamBytes > 64 * 1024 * 1024) {
                throw new RuntimeException('PDF decoded stream data exceeds validation limits.');
            }
            $walk($object->getDictionary()->dictionary, $depth + 1, $actionContext);

            return;
        }

        if ($value instanceof ReferenceValueArray) {
            foreach ($value->referenceValues as $reference) {
                $walk($reference, $depth + 1, $actionContext);
            }

            return;
        }

        if ($value instanceof DictionaryArrayValue) {
            foreach ($value->dictionaries as $dictionary) {
                $walk($dictionary, $depth + 1, $actionContext);
            }

            return;
        }

        if ($value instanceof ArrayValue) {
            foreach ($value->value as $item) {
                if (is_object($item) || is_array($item)) {
                    $walk($item, $depth + 1, $actionContext);
                } elseif (is_string($item) && preg_match('/^\d+\s+\d+\s+R$/', $item)) {
                    $parts = preg_split('/\s+/', $item);
                    $walk(new ReferenceValue((int) $parts[0], (int) $parts[1]), $depth + 1, $actionContext);
                }
            }

            return;
        }

        if ($value instanceof Dictionary) {
            foreach ($value->dictionaryEntries as $entry) {
                $key = $entry->key instanceof NameObjectStringValue ? $entry->key->getText() : $entry->key->value;
                $normalized = strtolower(ltrim($key, '/'));
                if (in_array($normalized, [
                    'aa', 'openaction', 'js', 'javascript', 'embeddedfiles', 'embeddedfile',
                    'ef', 'af', 'xfa', 'richmedia', '3d', 'launch', 'submitform',
                    'importdata', 'gotor', 'gotoe', 'rendition', 'movie', 'sound',
                    'filespec',
                ], true)) {
                    throw new RuntimeException('PDF contains prohibited active content or attachments.');
                }

                if ($actionContext && $normalized === 's') {
                    $action = $entry->value instanceof NameObjectStringValue
                        ? strtolower($entry->value->getText())
                        : ($entry->value instanceof NameValue ? strtolower($entry->value->value) : '');
                    if ($action !== 'goto') {
                        throw new RuntimeException('PDF contains an unsupported action.');
                    }
                }

                $walk($entry->value, $depth + 1, $actionContext || in_array($normalized, ['a', 'next'], true));
            }

            return;
        }

        if ($value instanceof NameObjectStringValue) {
            if (in_array(strtolower($value->getText()), [
                'javascript', 'launch', 'uri', 'gotor', 'gotoe', 'submitform',
                'importdata', 'rendition', 'movie', 'sound', 'richmediaexecute', 'embeddedfile',
            ], true)) {
                throw new RuntimeException('PDF contains a prohibited action.');
            }

            return;
        }

        if ($value instanceof NameValue) {
            $name = strtolower($value->value);
            if (in_array($name, ['javascript', 'launch', 'uri', 'gotor', 'gotoe', 'submitform', 'importdata', 'rendition', 'movie', 'sound', 'embeddedfile'], true)) {
                throw new RuntimeException('PDF contains a prohibited action.');
            }
        }

        if (is_array($value)) {
            foreach ($value as $item) {
                $walk($item, $depth + 1, $actionContext);
            }
        }
    };

    $catalog = $document->getCatalog();
    $walk($catalog->dictionary);
    exit(0);
} catch (Throwable) {
    // Fail closed. Parser details and uploaded content are never printed/logged.
    exit(1);
}
