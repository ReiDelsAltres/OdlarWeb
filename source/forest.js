const forest = document.createElement('div');
forest.className = 'forest-background';
forest.setAttribute('aria-hidden', 'true');

const assets = new URL('../assets/', document.currentScript.src);
for (const source of ['IMG.jpg', 'about/autumn.jpg', 'about/winter.jpg', 'about/spring.jpg']) {
    const image = document.createElement('img');
    image.src = new URL(source, assets);
    image.alt = '';
    forest.appendChild(image);
}

const forestMotion = document.querySelector('#forest-motion');
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
let motionPreference;
let forestStart = Date.now();

try {
    forestStart = Number(sessionStorage.getItem('forest-start')) || forestStart;
    sessionStorage.setItem('forest-start', forestStart);
    motionPreference = sessionStorage.getItem('forest-motion');
} catch {
}

function setForestMotion() {
    const enabled = motionPreference ? motionPreference === 'on' : !reducedMotion.matches;

    if (enabled && forest.dataset.motion !== 'on') {
        document.body.style.setProperty('--forest-offset', (forestStart - Date.now()) + 'ms');
    }

    forest.dataset.motion = enabled ? 'on' : 'off';
    if (forestMotion) forestMotion.checked = enabled;
}

setForestMotion();
document.body.prepend(forest);

reducedMotion.addEventListener('change', setForestMotion);

if (forestMotion) {
    forestMotion.addEventListener('change', () => {
        motionPreference = forestMotion.checked ? 'on' : 'off';
        setForestMotion();

        try {
            sessionStorage.setItem('forest-motion', motionPreference);
        } catch {
        }
    });
}
