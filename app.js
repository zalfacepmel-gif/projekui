const STORAGE_KEY = "dataPegawai";

const DEFAULT_PEGAWAI = [
    { id: 1, foto: "gambar/vini.jpg", nama: "vini", jk: "L", tanggal: "1945-07-09", jabatan: "Direktur", keterangan: "-" },
    { id: 2, foto: "gambar/roaldo.jpg", nama: "Ronaldo", jk: "L", tanggal: "1998-01-10", jabatan: "Manager", keterangan: "-" },
    { id: 3, foto: "gambar/beli.jpg", nama: "Belingham", jk: "L", tanggal: "2000-03-15", jabatan: "Staff", keterangan: "-" },
    { id: 4, foto: "gambar/mesi.jpg", nama: "mesi", jk: "L", tanggal: "1995-07-20", jabatan: "Supervisor", keterangan: "-" },
    { id: 5, foto: "gambar/freya.jpg", nama: "Freya", jk: "P", tanggal: "1999-05-05", jabatan: "Admin", keterangan: "-" }
];

function getDataPegawai() {
    const data = localStorage.getItem(STORAGE_KEY);

    if (!data) {
        simpanDataPegawai(DEFAULT_PEGAWAI);
        return [...DEFAULT_PEGAWAI];
    }

    try {
        return JSON.parse(data);
    } catch {
        simpanDataPegawai(DEFAULT_PEGAWAI);
        return [...DEFAULT_PEGAWAI];
    }
}

function simpanDataPegawai(data) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
}

function escapeHtml(value) {
    return String(value || "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function formatTanggal(value) {
    if (!value) return "-";

    const bulan = [
        "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    ];
    const [tahun, bulanIndex, tanggal] = value.split("-");

    return `${Number(tanggal)} ${bulan[Number(bulanIndex) - 1]} ${tahun}`;
}

function bacaFoto(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = reject;
        reader.readAsDataURL(file);
    });
}

function halamanTabel() {
    const tbody = document.querySelector("#dataPegawai");
    if (!tbody) return;

    function render() {
        const pegawai = getDataPegawai();

        tbody.innerHTML = pegawai.map((item, index) => `
            <tr>
                <td>${index + 1}</td>
                <td><img src="${escapeHtml(item.foto)}" width="100" alt="Foto ${escapeHtml(item.nama)}"></td>
                <td>${escapeHtml(item.nama)}</td>
                <td>${escapeHtml(item.jk)}</td>
                <td>${formatTanggal(item.tanggal)}</td>
                <td>${escapeHtml(item.jabatan)}</td>
                <td>${escapeHtml(item.keterangan || "-")}</td>
                <td class="aksi">
                    <a class="tombol edit" href="form.html?id=${item.id}">Edit</a>
                    <button class="tombol hapus" type="button" data-id="${item.id}">Hapus</button>
                </td>
            </tr>
        `).join("");

        if (pegawai.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="kosong">Data pegawai kosong.</td></tr>`;
        }
    }

    tbody.addEventListener("click", (event) => {
        const tombolHapus = event.target.closest(".hapus");
        if (!tombolHapus) return;

        const id = Number(tombolHapus.dataset.id);
        const pegawai = getDataPegawai();
        const data = pegawai.find((item) => item.id === id);

        if (!data || !confirm(`Hapus data ${data.nama}?`)) return;

        simpanDataPegawai(pegawai.filter((item) => item.id !== id));
        render();
    });

    render();
}

function halamanForm() {
    const form = document.querySelector("#formPegawai");
    if (!form) return;

    const params = new URLSearchParams(window.location.search);
    const idEdit = Number(params.get("id"));
    const pegawai = getDataPegawai();
    const dataEdit = pegawai.find((item) => item.id === idEdit);

    if (dataEdit) {
        document.querySelector("#judulForm").textContent = "Edit Pegawai";
        form.elements.id.value = dataEdit.id;
        form.elements.nama.value = dataEdit.nama;
        form.elements.tanggal.value = dataEdit.tanggal;
        form.elements.jabatan.value = dataEdit.jabatan;
        form.elements.keterangan.value = dataEdit.keterangan || "-";
        form.querySelector(`[name="jk"][value="${dataEdit.jk}"]`).checked = true;
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();

        const id = Number(form.elements.id.value);
        const fotoFile = form.elements.foto.files[0];
        const dataLama = pegawai.find((item) => item.id === id);
        const foto = fotoFile ? await bacaFoto(fotoFile) : dataLama?.foto || "gambar/vini.jpg";

        const dataBaru = {
            id: id || Date.now(),
            foto,
            nama: form.elements.nama.value.trim(),
            jk: form.elements.jk.value,
            tanggal: form.elements.tanggal.value,
            jabatan: form.elements.jabatan.value,
            keterangan: form.elements.keterangan.value.trim() || "-"
        };

        if (!dataBaru.nama || !dataBaru.jk || !dataBaru.tanggal || !dataBaru.jabatan) {
            alert("Nama, jenis kelamin, tanggal lahir, dan jabatan wajib diisi.");
            return;
        }

        const hasil = id
            ? pegawai.map((item) => item.id === id ? dataBaru : item)
            : [...pegawai, dataBaru];

        simpanDataPegawai(hasil);
        window.location.href = "tabel.html";
    });
}

document.addEventListener("DOMContentLoaded", () => {
    halamanTabel();
    halamanForm();
});
