# Soal 3 — Alasan Temperature 0.0 dan Kapan Few-shot Lebih Tepat

1. **Determinisme untuk proses perbankan.** Temperature 0.0 membuat model selalu memilih token dengan probabilitas tertinggi, sehingga pertanyaan yang sama dari teller mana pun menghasilkan jawaban yang sama dan dapat diaudit.
2. **Menekan halusinasi angka.** Pada temperature tinggi model bisa "mengambil sampel" angka yang tidak ada di dokumen (misal limit Rp 75 juta). Dengan 0.0 model paling mengikuti konteks SOP yang diberikan di system prompt.
3. **Kepatuhan format JSON.** Variasi rendah menjaga struktur `{"jawaban","sumber_ditemukan","tingkat_keyakinan"}` tetap konsisten; ditambah `format` JSON schema di Ollama sehingga output selalu dapat di-parse sistem.
4. **Few-shot lebih tepat daripada zero-shot** ketika model kecil (3B/7B) masih salah menilai `tingkat_keyakinan`, salah memakai kalimat "Informasi tidak ditemukan dalam dokumen", atau keluaran harus mengikuti gaya/istilah tertentu; 2–3 contoh tanya-jawab (termasuk satu contoh pertanyaan di luar dokumen) mengajarkan pola tersebut secara langsung.
5. **Zero-shot dipilih lebih dulu** bila instruksi sudah jelas, skema dipaksa lewat `format`, dan konteks dokumen panjang; few-shot menambah token (memakan `num_ctx`) dan berisiko model menyalin isi contoh, jadi baru dipakai bila hasil zero-shot terbukti belum konsisten.
