document.addEventListener("DOMContentLoaded", function () {
    const FAKULTAS_PRODI = {
        "Fakultas Agama Islam": [
            "Pendidikan Agama Islam",
            "Pendidikan Bahasa Arab",
            "Ekonomi Syari'ah",
        ],
        "Fakultas Teknologi Informasi": [
            "Informatika",
            "Sistem Informasi",
        ],
        "Fakultas Ilmu Pendidikan": [
            "Pendidikan Matematika",
            "Pendidikan Bahasa Inggris",
            "Pendidikan Biologi",
            "Pendidikan Fisika",
        ],
        "Fakultas Pertanian": [
            "Agribisnis",
            "Agroekoteknologi",
            "Teknologi Hasil Pertanian",
            "Rekayasa Pertanian dan Biosistem",
        ],
        "Fakultas Ekonomi": ["Manajemen"],
        "Pascasarjana": ["S2 Pendidikan Agama Islam"],
    };

    let index = 0;

    /**
     * KETUA PENGUSUL
     */
    const ketuaSelect = document.getElementById("ketua_dosen_id");
    const ketuaFakultas = document.getElementById("ketua_fakultas");
    const ketuaProdi = document.getElementById("ketua_prodi");

    if (ketuaSelect) {
        ketuaSelect.addEventListener("change", function () {
            const dosen = window.dosens.find((d) => d.id == this.value);

            ketuaFakultas.value = dosen?.fakultas || "";
            ketuaProdi.value = dosen?.prodi || "";
        });
    }
    const container = document.getElementById("tim-container");
    const btnAdd = document.getElementById("btn-add-member");

    function createMemberRow(i) {
        const wrapper = document.createElement("div");

        wrapper.classList.add(
            "border",
            "rounded-lg",
            "p-4",
            "bg-white",
            "member-item",
        );

        wrapper.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

                <div class="md:col-span-2">
                    <label class="form-label">Jenis Anggota</label>

                    <select
                        class="form-input member-type"
                        name="members[${i}][type]">

                        <option value="dosen">
                            Dosen
                        </option>

                        <option value="mahasiswa">
                            Mahasiswa
                        </option>

                    </select>
                </div>

                <div class="md:col-span-3 dosen-box">
                    <label class="form-label">Dosen</label>

                    <select
                        class="form-input dosen-select"
                        name="members[${i}][dosen_id]">

                        <option value="">
                            Pilih Dosen
                        </option>

                    </select>
                </div>

                <div class="md:col-span-2 dosen-fakultas-box">
                    <label class="form-label">Fakultas</label>

                    <input
                        type="text"
                        class="form-input dosen-fakultas"
                        readonly>
                </div>

                <div class="md:col-span-2 dosen-prodi-box">
                    <label class="form-label">Prodi</label>

                    <input
                        type="text"
                        class="form-input dosen-prodi"
                        readonly>
                </div>

                <div class="md:col-span-3 mahasiswa-box hidden">
                    <label class="form-label">
                        Nama Mahasiswa
                    </label>

                    <input
                        type="text"
                        class="form-input"
                        name="members[${i}][name]">
                </div>

                <div class="md:col-span-2 faculty-box hidden">
                    <label class="form-label">
                        Fakultas
                    </label>

                    <select
                        class="form-input faculty-select"
                        name="members[${i}][faculty]">

                        <option value="">
                            Pilih Fakultas
                        </option>

                    </select>
                </div>

                <div class="md:col-span-3 prodi-box hidden">
                    <label class="form-label">
                        Program Studi
                    </label>

                    <select
                        class="form-input prodi-select"
                        name="members[${i}][study_program]">

                        <option value="">
                            Pilih Program Studi
                        </option>

                    </select>
                </div>

            </div>

            <div class="mt-3">
                <button
                    type="button"
                    class="remove-member text-red-600 text-sm">

                    Hapus Anggota

                </button>
            </div>
        `;

        return wrapper;
    }

    function initRow(row) {
        const type = row.querySelector(".member-type");

        const dosenBox = row.querySelector(".dosen-box");
        const dosenFakultasBox = row.querySelector(".dosen-fakultas-box");
        const dosenProdiBox = row.querySelector(".dosen-prodi-box");

        const mahasiswaBox = row.querySelector(".mahasiswa-box");
        const facultyBox = row.querySelector(".faculty-box");
        const prodiBox = row.querySelector(".prodi-box");

        const dosenSelect = row.querySelector(".dosen-select");
        const dosenFakultas = row.querySelector(".dosen-fakultas");
        const dosenProdi = row.querySelector(".dosen-prodi");

        const facultySelect = row.querySelector(".faculty-select");
        const prodiSelect = row.querySelector(".prodi-select");

        /**
         * LOAD DOSEN
         */
        if (window.dosens) {
            window.dosens.forEach((dosen) => {
                const opt = document.createElement("option");

                opt.value = dosen.id;
                opt.textContent = dosen.nama;

                opt.dataset.fakultas = dosen.fakultas ?? "";
                opt.dataset.prodi = dosen.prodi ?? "";

                dosenSelect.appendChild(opt);
            });
        }

        /**
         * LOAD FAKULTAS
         */
        Object.keys(FAKULTAS_PRODI).forEach((fakultas) => {
            const opt = document.createElement("option");

            opt.value = fakultas;
            opt.textContent = fakultas;

            facultySelect.appendChild(opt);
        });

        /**
         * DOSEN CHANGE
         */
        dosenSelect.addEventListener("change", function () {
            const selected = this.options[this.selectedIndex];

            dosenFakultas.value = selected.dataset.fakultas || "";

            dosenProdi.value = selected.dataset.prodi || "";
        });

        /**
         * FAKULTAS CHANGE
         */
        facultySelect.addEventListener("change", function () {
            const prodis = FAKULTAS_PRODI[this.value] || [];

            prodiSelect.innerHTML =
                '<option value="">Pilih Program Studi</option>';

            prodis.forEach((prodi) => {
                const opt = document.createElement("option");

                opt.value = prodi;
                opt.textContent = prodi;

                prodiSelect.appendChild(opt);
            });
        });

        /**
         * SWITCH TYPE
         */
        type.addEventListener("change", function () {
            if (this.value === "dosen") {
                dosenBox.classList.remove("hidden");
                dosenFakultasBox.classList.remove("hidden");
                dosenProdiBox.classList.remove("hidden");

                mahasiswaBox.classList.add("hidden");
                facultyBox.classList.add("hidden");
                prodiBox.classList.add("hidden");
            } else {
                dosenBox.classList.add("hidden");
                dosenFakultasBox.classList.add("hidden");
                dosenProdiBox.classList.add("hidden");

                mahasiswaBox.classList.remove("hidden");
                facultyBox.classList.remove("hidden");
                prodiBox.classList.remove("hidden");
            }
        });

        /**
         * REMOVE
         */
        row.querySelector(".remove-member").addEventListener(
            "click",
            function () {
                row.remove();
            },
        );
    }

    function addMember() {
        const row = createMemberRow(index);

        container.appendChild(row);

        initRow(row);

        index++;
    }

    btnAdd.addEventListener("click", addMember);

    addMember();
});
