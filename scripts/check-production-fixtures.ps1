# Pre-production guard (checklist item 8).
# Fails if visual-only fixture markers, sample names or placeholder currency
# reach the compiled production assets.
param([string]$BuildPath = 'public/build')

$ErrorActionPreference = 'Stop'

if (-not (Test-Path -LiteralPath $BuildPath)) {
  Write-Error "Build directory not found: $BuildPath. Run npm run build first."
}

$patterns = @(
  'visual-only sample data',
  'Sample Course',
  'Sample Student',
  'Sample Message',
  'sample\.student',
  'sample\.sender',
  'example\.invalid',
  '(?<![\w$])[\u0024\u20AC\u00A3]\s?\d'
)

$hits = @()
Get-ChildItem -LiteralPath $BuildPath -Recurse -File |
  Where-Object { $_.Name -notmatch '(three\.module|GLTFLoader)' } |
  ForEach-Object {
  $path = $_.FullName
  foreach ($pattern in $patterns) {
    $match = Select-String -LiteralPath $path -Pattern $pattern -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($match) { $hits += [pscustomobject]@{ File = $path; Pattern = $pattern; Line = $match.Line.Trim() } }
  }
}

if ($hits.Count -gt 0) {
  $hits | Format-Table -AutoSize
  Write-Error "Production build contains fixture/sample/placeholder content. Blocking release."
}

Write-Output "PASS: no fixture markers, sample names or placeholder currency found in $BuildPath"
