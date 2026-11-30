// Filter kategori/tag bergaya "klik sekali sertakan, dua kali kecualikan, tiga kali hapus".
// Pasang: <form data-js="tag-filter"> berisi tombol <button data-tag-chip data-name="tag" data-value="5" data-state="0|1|2">.
// Status 1 = sertakan  -> input hidden  name[]      (mis. tag[])
// Status 2 = kecualikan -> input hidden name_not[]  (mis. tag_not[])
// Kotak <input data-tag-search> menyaring chip berdasarkan teks. Tombol [data-tag-clear] menghapus semua pilihan chip.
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
        sync(chip); // keadaan awal dari server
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
