// Homepage-only Knowledge Sculpture. Approved stack: Three.js + GLTFLoader,
// one live canvas, dynamic import, local GLB only, no external services.
// Critical hero copy and CTAs live outside this canvas.

const FALLBACK_FPS = 30;
const MAX_PIXEL_RATIO = 1.5;
const MAX_TEXTURE_SIZE = 1024;

function canRender() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return false;
  if (!window.matchMedia('(pointer: fine)').matches) return false;
  if (window.matchMedia('(max-width: 1023px)').matches) return false;
  try {
    const probe = document.createElement('canvas');
    return Boolean(probe.getContext('webgl2') || probe.getContext('webgl'));
  } catch {
    return false;
  }
}

function downscaleTextures(root, THREE) {
  root.traverse((object) => {
    const materials = Array.isArray(object.material) ? object.material : object.material ? [object.material] : [];
    materials.forEach((material) => {
      ['map', 'normalMap', 'roughnessMap', 'metalnessMap', 'emissiveMap', 'aoMap'].forEach((slot) => {
        const texture = material[slot];
        const image = texture?.image;
        if (!image || !image.width || image.width <= MAX_TEXTURE_SIZE) return;
        const scale = MAX_TEXTURE_SIZE / Math.max(image.width, image.height);
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(image.width * scale));
        canvas.height = Math.max(1, Math.round(image.height * scale));
        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
        const replacement = new THREE.CanvasTexture(canvas);
        replacement.colorSpace = texture.colorSpace;
        replacement.flipY = texture.flipY;
        material[slot] = replacement;
        texture.dispose();
      });
    });
  });
}

export async function initKnowledgeSculpture(signal) {
  const container = document.querySelector('[data-sculpture]');
  if (!container) return;
  if (!canRender()) {
    container.dataset.state = 'placeholder';
    return;
  }

  const modelUrl = container.dataset.modelSrc;
  if (!modelUrl) {
    container.dataset.state = 'placeholder';
    return;
  }

  container.dataset.state = 'loading';

  let THREE;
  let GLTFLoader;
  try {
    THREE = await import('three');
    ({ GLTFLoader } = await import('three/examples/jsm/loaders/GLTFLoader.js'));
  } catch {
    container.dataset.state = 'fallback';
    return;
  }
  if (signal.aborted) return;

  const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, MAX_PIXEL_RATIO));
  renderer.shadowMap.enabled = false;
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  container.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 100);
  camera.position.set(0, 0, 5);
  scene.add(new THREE.HemisphereLight(0xF4EFE6, 0x191917, 2));
  const key = new THREE.DirectionalLight(0xBDA477, 1.5);
  key.position.set(2, 3, 4);
  scene.add(key);

  const group = new THREE.Group();
  scene.add(group);

  let disposed = false;
  let frame = 0;
  let visible = true;
  let pointerX = 0;
  let pointerY = 0;
  let currentX = 0;
  let currentY = 0;
  let frames = 0;
  let windowStart = performance.now();
  let lowFrames = 0;
  let reducedQuality = false;
  let model = null;

  const resize = () => {
    const rect = container.getBoundingClientRect();
    if (!rect.width || !rect.height) return;
    renderer.setSize(rect.width, rect.height, false);
    camera.aspect = rect.width / rect.height;
    camera.updateProjectionMatrix();
  };

  const dispose = () => {
    if (disposed) return;
    disposed = true;
    cancelAnimationFrame(frame);
    if (model) {
      model.traverse((object) => {
        object.geometry?.dispose?.();
        const materials = Array.isArray(object.material) ? object.material : object.material ? [object.material] : [];
        materials.forEach((material) => {
          Object.values(material).forEach((value) => { if (value?.isTexture) value.dispose(); });
          material.dispose?.();
        });
      });
    }
    renderer.dispose();
    renderer.domElement.remove();
  };

  const fallback = () => {
    dispose();
    container.dataset.state = 'fallback';
  };

  const paint = () => {
    if (disposed) return;
    frame = requestAnimationFrame(paint);
    if (!visible || document.hidden || document.documentElement.dataset.effects === 'paused') return;

    currentX += (pointerX - currentX) * 0.08;
    currentY += (pointerY - currentY) * 0.08;
    group.rotation.y = currentX * 0.105; // max +/-6 degrees
    group.rotation.x = currentY * 0.105;

    renderer.render(scene, camera);
    frames += 1;

    const now = performance.now();
    if (now - windowStart >= 1000) {
      const fps = (frames * 1000) / (now - windowStart);
      frames = 0;
      windowStart = now;
      if (fps < FALLBACK_FPS) {
        lowFrames += 1;
        if (!reducedQuality) {
          reducedQuality = true;
          renderer.setPixelRatio(1);
          resize();
        } else if (lowFrames >= 2) {
          fallback();
        }
      } else {
        lowFrames = 0;
      }
    }
  };

  const onPointer = (event) => {
    const rect = container.getBoundingClientRect();
    pointerX = Math.max(-1, Math.min(1, (event.clientX - rect.left) / rect.width - 0.5));
    pointerY = Math.max(-1, Math.min(1, (event.clientY - rect.top) / rect.height - 0.5));
  };

  const observer = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; }, { threshold: 0 });
  observer.observe(container);
  window.addEventListener('resize', resize, { passive: true, signal });
  container.addEventListener('pointermove', onPointer, { passive: true, signal });
  signal.addEventListener('abort', () => { observer.disconnect(); dispose(); }, { once: true });

  resize();
  try {
    const loader = new GLTFLoader();
    const gltf = await loader.loadAsync(modelUrl);
    if (signal.aborted || disposed) { gltf.scene.traverse((o) => o.geometry?.dispose?.()); return; }
    downscaleTextures(gltf.scene, THREE);
    model = gltf.scene;
    group.add(model);
    container.dataset.state = 'ready';
    frame = requestAnimationFrame(paint);
    windowStart = performance.now();
  } catch {
    fallback();
  }
}
