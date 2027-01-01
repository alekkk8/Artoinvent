/**
 * UnduhGambarDesain — Mengekspor hasil pratinjau canvas menjadi berkas PNG.
 */
export class UnduhGambarDesain {
    constructor(canvas) {
        this.canvas = canvas;
    }

    ambilCanvas() {
        return this.canvas;
    }

    ubahKePNG(canvas = this.canvas) {
        return new Promise((resolve, reject) => {
            if (!canvas) {
                reject(new Error('Pratinjau canvas tidak ditemukan.'));
                return;
            }
            canvas.toBlob((blob) => {
                if (!blob) {
                    reject(new Error('Gagal mengonversi gambar ke format PNG.'));
                    return;
                }
                resolve(blob);
            }, 'image/png');
        });
    }

    unduhFile(blob, filename = 'desain-artoinvent.png') {
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    async download(filename = 'desain-artoinvent.png') {
        const blob = await this.ubahKePNG(this.ambilCanvas());
        this.unduhFile(blob, filename);
    }
}
