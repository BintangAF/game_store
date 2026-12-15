const registry = {};

export function register(name, init) {
    registry[name] = init;
}

export function bootAll(root = document) {
    root.querySelectorAll('[data-js]').forEach((el) => {
        el.dataset.js.split(' ').forEach((name) => {
            if (!registry[name]) return;
            registry[name](el);
        });
    });
}
