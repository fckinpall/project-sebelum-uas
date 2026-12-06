@extends('layouts.desa')

@section('title', 'Layanan Desa - Kantor Kepala Desa Gunungsindur')

@section('content')
<style>
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 50;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .modal-backdrop.is-open {
        display: flex;
        opacity: 1;
    }

    .modal-card {
        background: #ffffff;
        width: 100%;
        max-width: 680px;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
        overflow: hidden;
        transform: translateY(14px) scale(0.97);
        transition: transform 0.25s ease;
    }

    .modal-backdrop.is-open .modal-card {
        transform: translateY(0) scale(1);
    }

    .btn-detail-layanan {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-detail-layanan:hover {
        background: #047857;
        color: #ffffff;
        border-color: #047857;
        box-shadow: 0 4px 12px rgba(4, 120, 87, 0.22);
    }
</style>

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 animate-fade-up">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Daftar Layanan</span>
        <h1 class="text-3xl font-bold text-slate-900 mt-1">Layanan Administrasi Desa Gunungsindur</h1>
        <p class="text-slate-600 mt-2">
            Menampilkan {{ $layanan->count() }} jenis layanan beserta persyaratan dan estimasi waktu proses.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($layanan as $item)
            <article class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-emerald-200 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                <div style="height: 170px; background: #f8fafc; padding: 14px; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #f1f5f9;">
                    <img src="{{ asset($item->gambar) }}"
                         alt="{{ $item->nama_layanan }}"
                         style="max-height: 135px; width: auto; object-fit: contain; transition: transform 0.3s ease;"
                         class="group-hover:scale-105">
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md">
                                {{ $item->kategori }}
                            </span>
                            <span class="text-slate-400 font-mono">{{ $item->kode_layanan }}</span>
                        </div>

                        <h2 class="mt-3 text-lg font-bold text-slate-900 group-hover:text-emerald-800 transition-colors">
                            {{ $item->nama_layanan }}
                        </h2>

                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-600 space-y-1.5 mb-4">
                            <p><strong class="text-slate-800">Persyaratan:</strong> {{ $item->persyaratan }}</p>
                            <p><strong class="text-slate-800">Waktu Proses:</strong> {{ $item->waktu_proses }}</p>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: flex-end;">
                            <button type="button"
                                    class="btn-detail-layanan"
                                    onclick="bukaModalLayanan(this)"
                                    data-kode="{{ $item->kode_layanan }}"
                                    data-kategori="{{ $item->kategori }}"
                                    data-nama="{{ $item->nama_layanan }}"
                                    data-deskripsi="{{ $item->deskripsi }}"
                                    data-persyaratan="{{ $item->persyaratan }}"
                                    data-waktu="{{ $item->waktu_proses }}"
                                    data-gambar="{{ asset($item->gambar) }}">
                                <span>Detail Layanan</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>

<div id="modalLayanan" class="modal-backdrop" onclick="tutupModalDariLuar(event)">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalNamaLayanan">
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 22px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span id="modalKategori" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 999px;">
                    Kategori
                </span>
                <span id="modalKode" style="font-size: 12px; color: #64748b; font-family: monospace;">
                    LYN-000
                </span>
            </div>

            <button type="button"
                    onclick="tutupModalLayanan()"
                    aria-label="Tutup pop-up"
                    style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; font-size: 18px; line-height: 1; cursor: pointer;">
                &times;
            </button>
        </div>

        <div style="padding: 22px;">
            <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start;">
                <div style="flex: 0 0 180px; width: 180px; max-width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; text-align: center;">
                    <img id="modalGambar"
                         src=""
                         alt="Gambar Layanan"
                         style="width: 100%; height: 120px; object-fit: contain; display: block; margin: 0 auto;">
                </div>

                <div style="flex: 1 1 300px; min-width: 0;">
                    <h2 id="modalNamaLayanan" style="margin: 0; font-size: 21px; font-weight: 700; color: #0f172a; line-height: 1.3;">
                        Nama Layanan
                    </h2>

                    <p id="modalDeskripsi" style="margin: 10px 0 0; font-size: 14px; color: #475569; line-height: 1.6;">
                        Deskripsi layanan.
                    </p>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 20px;">
                <div style="flex: 1 1 240px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px;">
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">
                        Persyaratan Dokumen
                    </div>
                    <div id="modalPersyaratan" style="font-size: 13.5px; font-weight: 500; color: #1e293b; line-height: 1.5;">
                        -
                    </div>
                </div>

                <div style="flex: 1 1 170px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 12px 14px;">
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #15803d; margin-bottom: 4px;">
                        Estimasi Waktu Proses
                    </div>
                    <div id="modalWaktu" style="font-size: 13.5px; font-weight: 600; color: #0f172a; line-height: 1.5;">
                        -
                    </div>
                </div>
            </div>
        </div>

        <div style="padding: 14px 22px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="button"
                    onclick="tutupModalLayanan()"
                    style="padding: 8px 18px; border-radius: 9px; border: none; background: #047857; color: #ffffff; font-size: 13.5px; font-weight: 600; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function bukaModalLayanan(button) {
        const modal = document.getElementById('modalLayanan');

        document.getElementById('modalKode').textContent = 'Kode: ' + button.dataset.kode;
        document.getElementById('modalKategori').textContent = button.dataset.kategori;
        document.getElementById('modalNamaLayanan').textContent = button.dataset.nama;
        document.getElementById('modalDeskripsi').textContent = button.dataset.deskripsi;
        document.getElementById('modalPersyaratan').textContent = button.dataset.persyaratan;
        document.getElementById('modalWaktu').textContent = button.dataset.waktu;

        const img = document.getElementById('modalGambar');
        img.src = button.dataset.gambar;
        img.alt = button.dataset.nama;

        modal.style.display = 'flex';
        requestAnimationFrame(() => {
            modal.classList.add('is-open');
        });
        document.body.style.overflow = 'hidden';
    }

    function tutupModalLayanan() {
        const modal = document.getElementById('modalLayanan');
        modal.classList.remove('is-open');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 200);
    }

    function tutupModalDariLuar(event) {
        if (event.target.id === 'modalLayanan') {
            tutupModalLayanan();
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('modalLayanan');
            if (modal && modal.classList.contains('is-open')) {
                tutupModalLayanan();
            }
        }
    });
</script>
@endsection