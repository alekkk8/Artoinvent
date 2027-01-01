/**
 * PratinjauDesain — Merender rancangan furnitur 2D ke HTML5 Canvas.
 */
export class PratinjauDesain {
    constructor(canvas, options = {}) {
        this.canvas = canvas;
        this.ctx = canvas.getContext('2d');
        this.showGrid = options.showGrid ?? true;
        this.dataRender = null;
    }

    getCanvas() {
        return this.canvas;
    }

    renderDesain(konfigurasi) {
        this.dataRender = konfigurasi;
        const ctx = this.ctx;
        const w = this.canvas.width;
        const h = this.canvas.height;

        ctx.clearRect(0, 0, w, h);

        // Background
        ctx.fillStyle = '#edf1e9';
        ctx.fillRect(0, 0, w, h);

        // Grid
        if (this.showGrid) {
            ctx.strokeStyle = '#e1e7dc';
            ctx.lineWidth = 1;
            const step = 42;
            for (let x = 24; x < w; x += step) {
                ctx.beginPath();
                ctx.moveTo(x, 20);
                ctx.lineTo(x, h - 20);
                ctx.stroke();
            }
            for (let y = 20; y < h; y += step) {
                ctx.beginPath();
                ctx.moveTo(24, y);
                ctx.lineTo(w - 24, y);
                ctx.stroke();
            }
        }

        const palette = this.resolvePalette(konfigurasi.warna, konfigurasi.warna_tersedia);
        const ukuran = konfigurasi.ukuran || { panjang: 160, lebar: 80, tinggi: 75 };
        const komponen = Array.isArray(konfigurasi.komponen) ? konfigurasi.komponen : [];
        const bentuk = konfigurasi.bentuk || 'meja_makan';

        this.drawFurniture(ctx, w, h, bentuk, ukuran, palette, komponen);
        this.drawDimensionLabel(ctx, w, h, ukuran, palette.nama, komponen, konfigurasi.komponen_tersedia);

        return true;
    }

    resolvePalette(warnaId, warnaList = []) {
        const defaults = {
            natural: { nama: 'Natural', hex: '#b78a5e', apron: '#c7a27a', aksen: '#966b47' },
            walnut: { nama: 'Jati Tua', hex: '#78543b', apron: '#8e664a', aksen: '#593d2a' },
            espresso: { nama: 'Gelap Arang', hex: '#3b3e38', apron: '#4f534b', aksen: '#262824' },
            krem: { nama: 'Krem Kapur', hex: '#e6dbc8', apron: '#efe7d8', aksen: '#bfb199' },
        };

        const found = Array.isArray(warnaList) ? warnaList.find((c) => c.id === warnaId) : null;
        return found || defaults[warnaId] || defaults.natural;
    }

    drawFurniture(ctx, w, h, bentuk, ukuran, palette, komponen) {
        const cx = w / 2;
        const baseBottom = h - 78;
        const scale = Math.min((w - 180) / 240, (h - 170) / 220);

        const pPx = Math.max(120, Math.min(w - 140, ukuran.panjang * scale));
        const tPx = Math.max(70, Math.min(h - 150, ukuran.tinggi * scale));

        ctx.save();

        if (bentuk === 'meja_makan' || bentuk === 'meja_kerja' || bentuk === 'meja_tamu') {
            const topH = Math.max(14, Math.round(18 * (scale / 2.2)));
            const legW = Math.max(12, Math.round(20 * (scale / 2.2)));
            const topY = baseBottom - tPx;
            const leftX = cx - pPx / 2;

            // Apron
            ctx.fillStyle = palette.apron;
            ctx.fillRect(leftX + legW * 0.8, topY + topH, pPx - legW * 1.6, topH * 1.8);

            // Legs
            ctx.fillStyle = palette.aksen;
            const legInset = komponen.includes('kaki_lurus') ? legW : legW * 1.5;
            ctx.fillRect(leftX + legInset, topY + topH, legW, tPx - topH);
            ctx.fillRect(leftX + pPx - legInset - legW, topY + topH, legW, tPx - topH);

            // Optional bottom shelf / crossbar
            if (komponen.includes('rak_bawah') || komponen.includes('penyangga_kaki')) {
                ctx.fillStyle = palette.apron;
                ctx.fillRect(leftX + legInset + legW, baseBottom - tPx * 0.28, pPx - (legInset + legW) * 2, 10);
            }

            // Optional drawer on desk
            if (bentuk === 'meja_kerja' && komponen.includes('laci_kanan')) {
                const dw = Math.min(110, pPx * 0.3);
                const dh = tPx * 0.34;
                ctx.fillStyle = palette.apron;
                ctx.fillRect(leftX + pPx - legInset - legW - dw - 4, topY + topH + 2, dw, dh);
                ctx.strokeStyle = palette.aksen;
                ctx.lineWidth = 2;
                ctx.strokeRect(leftX + pPx - legInset - legW - dw - 4, topY + topH + 2, dw, dh);
                ctx.fillStyle = palette.aksen;
                ctx.fillRect(leftX + pPx - legInset - legW - dw / 2 - 12, topY + topH + dh / 2, 16, 4);
            }

            // Tabletop
            ctx.fillStyle = palette.hex;
            this.roundRect(ctx, leftX, topY, pPx, topH, 3);
            ctx.fill();
        } else if (bentuk === 'kursi_santai') {
            const seatW = pPx * 0.9;
            const seatY = baseBottom - tPx * 0.45;
            const leftX = cx - seatW / 2;

            // Backrest
            ctx.fillStyle = palette.hex;
            this.roundRect(ctx, leftX + 12, baseBottom - tPx, seatW - 24, tPx * 0.55, 6);
            ctx.fill();

            // Cushion
            if (komponen.includes('bantalan_duduk')) {
                ctx.fillStyle = '#e6dbc8';
                this.roundRect(ctx, leftX + 10, seatY - 16, seatW - 20, 18, 4);
                ctx.fill();
            }

            // Seat frame
            ctx.fillStyle = palette.apron;
            ctx.fillRect(leftX, seatY, seatW, 14);

            // Legs
            ctx.fillStyle = palette.aksen;
            ctx.fillRect(leftX + 8, seatY + 14, 14, baseBottom - (seatY + 14));
            ctx.fillRect(leftX + seatW - 22, seatY + 14, 14, baseBottom - (seatY + 14));

            // Armrests
            if (komponen.includes('sandaran_tangan')) {
                ctx.fillStyle = palette.aksen;
                ctx.fillRect(leftX, seatY - tPx * 0.25, 14, tPx * 0.25);
                ctx.fillRect(leftX + seatW - 14, seatY - tPx * 0.25, 14, tPx * 0.25);
                ctx.fillStyle = palette.hex;
                ctx.fillRect(leftX - 4, seatY - tPx * 0.28, 22, 10);
                ctx.fillRect(leftX + seatW - 18, seatY - tPx * 0.28, 22, 10);
            }
        } else if (bentuk === 'lemari_dua_pintu') {
            const topY = baseBottom - tPx;
            const leftX = cx - pPx / 2;
            const drawerH = komponen.includes('laci_bawah') ? tPx * 0.2 : 0;

            // Body
            ctx.fillStyle = palette.hex;
            this.roundRect(ctx, leftX, topY, pPx, tPx - 12, 3);
            ctx.fill();

            // Two doors
            const doorH = tPx - 24 - drawerH;
            ctx.fillStyle = palette.apron;
            ctx.fillRect(leftX + 8, topY + 8, pPx / 2 - 12, doorH);
            ctx.fillRect(cx + 4, topY + 8, pPx / 2 - 12, doorH);

            if (komponen.includes('cermin_pintu')) {
                ctx.fillStyle = '#dce8ec';
                ctx.fillRect(leftX + 18, topY + 20, pPx / 2 - 32, doorH - 24);
            }

            // Handles
            ctx.fillStyle = palette.aksen;
            ctx.fillRect(cx - 12, topY + doorH * 0.45, 5, 22);
            ctx.fillRect(cx + 7, topY + doorH * 0.45, 5, 22);

            // Bottom drawer
            if (drawerH > 0) {
                ctx.fillStyle = palette.apron;
                ctx.fillRect(leftX + 8, topY + doorH + 14, pPx - 16, drawerH - 8);
                ctx.fillStyle = palette.aksen;
                ctx.fillRect(cx - 14, topY + doorH + 14 + (drawerH - 8) / 2 - 2, 28, 4);
            }

            // Base plinth
            ctx.fillStyle = palette.aksen;
            ctx.fillRect(leftX + 8, baseBottom - 12, 18, 12);
            ctx.fillRect(leftX + pPx - 26, baseBottom - 12, 18, 12);
        } else if (bentuk === 'rak_buku') {
            const topY = baseBottom - tPx;
            const leftX = cx - pPx / 2;

            if (komponen.includes('panel_belakang')) {
                ctx.fillStyle = palette.apron;
                ctx.fillRect(leftX + 8, topY + 6, pPx - 16, tPx - 18);
            }

            // Side uprights
            ctx.fillStyle = palette.aksen;
            ctx.fillRect(leftX, topY, 12, tPx);
            ctx.fillRect(leftX + pPx - 12, topY, 12, tPx);

            // 5 shelves
            ctx.fillStyle = palette.hex;
            const levels = 5;
            for (let i = 0; i < levels; i++) {
                const sy = topY + (i * (tPx - 24)) / (levels - 1);
                ctx.fillRect(leftX, sy, pPx, 10);
            }

            if (komponen.includes('laci_bawah')) {
                ctx.fillStyle = palette.apron;
                ctx.fillRect(leftX + 12, baseBottom - 44, pPx - 24, 34);
                ctx.fillStyle = palette.aksen;
                ctx.fillRect(cx - 14, baseBottom - 29, 28, 4);
            }
        } else if (bentuk === 'tempat_tidur') {
            const topY = baseBottom - tPx;
            const leftX = cx - pPx / 2;
            const headH = komponen.includes('headboard_tinggi') ? tPx * 0.72 : tPx * 0.5;

            // Headboard
            ctx.fillStyle = palette.aksen;
            this.roundRect(ctx, leftX, baseBottom - headH - 28, pPx, headH, 4);
            ctx.fill();

            // Mattress
            ctx.fillStyle = '#f3efe6';
            this.roundRect(ctx, leftX + 10, baseBottom - 62, pPx - 20, 32, 4);
            ctx.fill();

            // Bed frame
            ctx.fillStyle = palette.hex;
            ctx.fillRect(leftX, baseBottom - 34, pPx, 20);

            if (komponen.includes('laci_kolong')) {
                ctx.fillStyle = palette.apron;
                ctx.fillRect(leftX + 24, baseBottom - 16, pPx / 2 - 32, 14);
                ctx.fillRect(cx + 8, baseBottom - 16, pPx / 2 - 32, 14);
            }

            // Legs
            ctx.fillStyle = palette.aksen;
            ctx.fillRect(leftX + 8, baseBottom - 14, 14, 14);
            ctx.fillRect(leftX + pPx - 22, baseBottom - 14, 14, 14);
        } else if (bentuk === 'ayunan_taman') {
            const topY = baseBottom - tPx;
            const leftX = cx - pPx / 2;

            // A-frame posts
            ctx.strokeStyle = palette.aksen;
            ctx.lineWidth = 12;
            ctx.beginPath();
            ctx.moveTo(leftX + 24, baseBottom);
            ctx.lineTo(leftX + 44, topY + 14);
            ctx.moveTo(leftX + pPx - 24, baseBottom);
            ctx.lineTo(leftX + pPx - 44, topY + 14);
            ctx.stroke();

            // Top beam
            ctx.fillStyle = palette.hex;
            ctx.fillRect(leftX + 24, topY + 8, pPx - 48, 14);

            // Optional canopy
            if (komponen.includes('kanopi_atas')) {
                ctx.fillStyle = '#2b5945';
                this.roundRect(ctx, leftX + 14, topY - 4, pPx - 28, 18, 4);
                ctx.fill();
            }

            // Chains
            ctx.strokeStyle = '#5f7065';
            ctx.lineWidth = 3;
            const benchW = pPx * 0.62;
            const benchX = cx - benchW / 2;
            ctx.beginPath();
            ctx.moveTo(benchX + 14, topY + 22);
            ctx.lineTo(benchX + 14, baseBottom - 46);
            ctx.moveTo(benchX + benchW - 14, topY + 22);
            ctx.lineTo(benchX + benchW - 14, baseBottom - 46);
            ctx.stroke();

            // Swing bench
            ctx.fillStyle = palette.apron;
            ctx.fillRect(benchX, baseBottom - 84, benchW, 34);
            ctx.fillStyle = palette.hex;
            ctx.fillRect(benchX - 6, baseBottom - 50, benchW + 12, 14);

            if (komponen.includes('sandaran_tangan')) {
                ctx.fillStyle = palette.aksen;
                ctx.fillRect(benchX - 6, baseBottom - 70, 10, 20);
                ctx.fillRect(benchX + benchW - 4, baseBottom - 70, 10, 20);
            }
        }

        ctx.restore();
    }

    drawDimensionLabel(ctx, w, h, ukuran, colorName, komponen, komponenList = []) {
        const compLabels = Array.isArray(komponenList)
            ? komponenList.filter((c) => komponen.includes(c.id)).map((c) => c.label)
            : [];
        const parts = [
            `${ukuran.panjang} × ${ukuran.lebar} × ${ukuran.tinggi} cm`,
            colorName,
            ...compLabels,
        ];
        const text = parts.join('  ·  ');

        ctx.save();
        ctx.font = '500 13px Inter, sans-serif';
        ctx.fillStyle = '#5f7065';
        ctx.textAlign = 'center';
        ctx.fillText(text, w / 2, h - 26);
        ctx.restore();
    }

    roundRect(ctx, x, y, width, height, radius) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.lineTo(x + width - radius, y);
        ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
        ctx.lineTo(x + width, y + height - radius);
        ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
        ctx.lineTo(x + radius, y + height);
        ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
        ctx.lineTo(x, y + radius);
        ctx.quadraticCurveTo(x, y, x + radius, y);
        ctx.closePath();
    }
}
