import { PratinjauDesain } from './pratinjau';

/**
 * EditorDesain — Mengelola kontrol penyesuaian ukuran, warna, dan komponen furnitur 2D.
 */
export class EditorDesain {
    constructor({ canvas, templateConfig, form, errorBox }) {
        this.templateConfig = templateConfig;
        this.pratinjau = new PratinjauDesain(canvas, { showGrid: true });
        this.form = form;
        this.errorBox = errorBox;

        const ukuran = templateConfig.ukuran || {};
        const defaultKomponen = (templateConfig.komponen_tersedia || [])
            .filter((k) => k.default)
            .map((k) => k.id);

        this.konfigurasiDesain = {
            bentuk: templateConfig.bentuk || 'meja_makan',
            ukuran: {
                panjang: ukuran.panjang?.default ?? 160,
                lebar: ukuran.lebar?.default ?? 80,
                tinggi: ukuran.tinggi?.default ?? 75,
            },
            warna: templateConfig.warna_default || 'natural',
            warna_tersedia: templateConfig.warna_tersedia || [],
            komponen: defaultKomponen,
            komponen_tersedia: templateConfig.komponen_tersedia || [],
        };

        this.bindControls();
        this.syncHiddenInput();
        this.pratinjau.renderDesain(this.konfigurasiDesain);
    }

    bindControls() {
        const panjangInput = document.getElementById('input-panjang');
        const lebarInput = document.getElementById('input-lebar');
        const tinggiInput = document.getElementById('input-tinggi');
        const applyBtn = document.getElementById('btn-terapkan-perubahan');
        const colorBtns = document.querySelectorAll('[data-color-id]');
        const compCheckboxes = document.querySelectorAll('[data-komponen-id]');
        const colorLabel = document.getElementById('label-warna-aktif');

        const updateFromInputs = () => {
            const p = Number(panjangInput?.value);
            const l = Number(lebarInput?.value);
            const t = Number(tinggiInput?.value);

            const error = this.validateUkuran(p, l, t);
            if (error) {
                this.showError(error);
                return false;
            }

            this.clearError();
            this.konfigurasiDesain.ukuran = { panjang: p, lebar: l, tinggi: t };
            this.perbaruiDesain();
            return true;
        };

        applyBtn?.addEventListener('click', updateFromInputs);

        [panjangInput, lebarInput, tinggiInput].forEach((input) => {
            input?.addEventListener('change', updateFromInputs);
        });

        colorBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const colorId = btn.dataset.colorId;
                const colorName = btn.dataset.colorName;
                this.ubahWarna(colorId);

                colorBtns.forEach((b) => {
                    b.classList.remove('ring-2', 'ring-[#123f30]', 'ring-offset-2');
                });
                btn.classList.add('ring-2', 'ring-[#123f30]', 'ring-offset-2');
                if (colorLabel && colorName) {
                    colorLabel.textContent = colorName;
                }
            });
        });

        compCheckboxes.forEach((cb) => {
            cb.addEventListener('change', () => {
                const selected = Array.from(compCheckboxes)
                    .filter((item) => item.checked)
                    .map((item) => item.dataset.komponenId);
                this.ubahKomponen(selected);
            });
        });

        this.form?.addEventListener('submit', (e) => {
            if (!updateFromInputs()) {
                e.preventDefault();
                return;
            }
            this.syncHiddenInput();
        });
    }

    validateUkuran(panjang, lebar, tinggi) {
        const bounds = this.templateConfig.ukuran || {};
        const checks = [
            ['Panjang', panjang, bounds.panjang],
            ['Lebar', lebar, bounds.lebar],
            ['Tinggi', tinggi, bounds.tinggi],
        ];

        for (const [label, value, rule] of checks) {
            if (!Number.isFinite(value) || !Number.isInteger(value)) {
                return `${label} harus berupa bilangan bulat (cm).`;
            }
            if (rule && (value < rule.min || value > rule.max)) {
                return `${label} harus berada di antara ${rule.min} cm hingga ${rule.max} cm.`;
            }
        }
        return null;
    }

    ubahWarna(warna) {
        this.konfigurasiDesain.warna = warna;
        this.perbaruiDesain();
    }

    ubahKomponen(komponen) {
        this.konfigurasiDesain.komponen = komponen;
        this.perbaruiDesain();
    }

    perbaruiDesain() {
        this.syncHiddenInput();
        this.pratinjau.renderDesain(this.konfigurasiDesain);
        return this.konfigurasiDesain;
    }

    syncHiddenInput() {
        const hidden = document.getElementById('input-konfigurasi-desain');
        if (hidden) {
            hidden.value = JSON.stringify({
                bentuk: this.konfigurasiDesain.bentuk,
                ukuran: this.konfigurasiDesain.ukuran,
                warna: this.konfigurasiDesain.warna,
                komponen: this.konfigurasiDesain.komponen,
            });
        }
    }

    showError(message) {
        if (!this.errorBox) return;
        this.errorBox.textContent = message;
        this.errorBox.classList.remove('hidden');
    }

    clearError() {
        if (!this.errorBox) return;
        this.errorBox.textContent = '';
        this.errorBox.classList.add('hidden');
    }
}
