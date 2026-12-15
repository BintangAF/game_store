export default function tagFilter(form) {
    const chips = [...form.querySelectorAll('[data-tag-chip]')];

    const sync = (chip) => {
        const { name, value } = chip.dataset;
        const state = Number(chip.dataset.state || 0);
        form.querySelectorAll(`input[data-for="${name}:${value}"]`).forEach((el) => el.remove());
        if (state === 0) return;

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = state === 1 ? `${name}[]` : `${name}_not[]`;
        input.value = value;
        input.dataset.for = `${name}:${value}`;
        form.append(input);
        chip.setAttribute('aria-pressed', 'true');
    };

    const setState = (chip, state) => {
        chip.dataset.state = String(state);
        if (state === 0) chip.removeAttribute('aria-pressed');
        sync(chip);
    };

    chips.forEach((chip) => {
        sync(chip);
        chip.addEventListener('click', () => setState(chip, (Number(chip.dataset.state || 0) + 1) % 3));
    });

    form.querySelector('[data-tag-search]')?.addEventListener('input', (e) => {
        const term = e.target.value.trim().toLowerCase();
        chips.forEach((chip) => {
            chip.hidden = term !== '' && !chip.textContent.toLowerCase().includes(term);
        });
    });

    form.querySelector('[data-tag-clear]')?.addEventListener('click', () => chips.forEach((chip) => setState(chip, 0)));
}
