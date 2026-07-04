<?php

namespace App\Controllers;

use App\Libraries\TeaBlockchain;
use App\Libraries\TransactionQueue;
use CodeIgniter\Controller;

/**
 * Home
 *
 * Single controller for the TeaChain demo. State (the pending queue and
 * the committed chain) lives in the session so the three ADTs behave
 * like a real running system across requests, without needing a
 * database for this prototype stage.
 */
class Home extends Controller
{
    public function index()
    {
        $queue = $this->getQueue();
        $chain = $this->getChain();

        $validation = session()->getFlashdata('validation');
        $traceResult = session()->getFlashdata('trace_result');
        $traceKode = session()->getFlashdata('trace_kode');

        // Read-only actions can be handled straight from GET query params
        if ($this->request->getGet('validate') === '1') {
            $validation = $chain->validateChain();
        }

        $kode = $this->request->getGet('kode');
        if (! empty($kode)) {
            $traceResult = $chain->searchByProduk($kode);
            $traceKode = $kode;
        }

        $pendingCodes = array_values(array_unique(array_filter(array_map(
            static fn ($tx) => $tx['data']['kodeProduk'] ?? null,
            $queue->toArray()
        ))));

        $data = [
            'roles'        => $this->roles(),
            'queue'        => $queue->toArray(),
            'blocks'       => $chain->toArray(),
            'chainCount'   => $chain->count(),
            'knownCodes'   => array_values(array_unique(array_merge($chain->knownCodes(), $pendingCodes))),
            'suggestedCode'=> 'TEA-' . strtoupper(bin2hex(random_bytes(3))),
            'validation'   => $validation,
            'traceResult'  => $traceResult,
            'traceKode'    => $traceKode,
        ];

        return view('teachain/index', $data);
    }

    public function enqueue()
    {
        $role = $this->request->getPost('role');
        $roles = $this->roles();

        if (! isset($roles[$role])) {
            return redirect()->to('/')->with('error', 'Peran tidak dikenali.');
        }

        $data = [];
        foreach ($roles[$role]['fields'] as $field) {
            $value = trim((string) $this->request->getPost($field['key']));
            if ($value === '') {
                return redirect()->to('/')->with('error', 'Lengkapi seluruh field pada form ' . $roles[$role]['label'] . '.');
            }
            $data[$field['key']] = esc($value);
        }

        $queue = $this->getQueue();
        $queue->enqueue([
            'role'       => $role,
            'data'       => $data,
            'enqueuedAt' => date('c'),
        ]);
        $this->saveQueue($queue);

        return redirect()->to('/')->with('message', 'Transaksi masuk ke antrean (kode produk: ' . $data['kodeProduk'] . ').');
    }

    public function commit()
    {
        $queue = $this->getQueue();

        if ($queue->isEmpty()) {
            return redirect()->to('/')->with('error', 'Antrean masih kosong, belum ada yang bisa di-commit.');
        }

        $transactions = $queue->drainAll();
        $chain = $this->getChain();
        $block = $chain->addBlock($transactions);

        $this->saveQueue($queue);
        $this->saveChain($chain);

        return redirect()->to('/')->with('message', "Blok #{$block->index} berhasil ditambahkan ke rantai ({$block->hash}).");
    }

    public function tamper()
    {
        $blockIndex = (int) $this->request->getPost('blockIndex');
        $txIndex = (int) $this->request->getPost('txIndex');
        $field = $this->request->getPost('field');
        $newValue = trim((string) $this->request->getPost('newValue'));

        if ($newValue === '' || $field === null) {
            return redirect()->to('/')->with('error', 'Isi nilai baru sebelum memanipulasi data.');
        }

        $chain = $this->getChain();
        $block = $chain->getBlockByIndex($blockIndex);

        if ($block === null || ! isset($block->transactions[$txIndex])) {
            return redirect()->to('/')->with('error', 'Blok atau transaksi tidak ditemukan.');
        }

        // Deliberately mutate the transaction data WITHOUT recomputing
        // merkleRoot/hash, so validateChain() can catch the mismatch.
        $block->transactions[$txIndex]['data'][$field] = esc($newValue);
        $this->saveChain($chain);

        return redirect()->to('/')->with(
            'message',
            "Data diubah langsung: Blok #{$blockIndex}, field \"{$field}\" -> \"{$newValue}\". Jalankan validasi untuk melihat dampaknya."
        );
    }

    public function reset()
    {
        session()->remove('teachain_queue');
        session()->remove('teachain_chain');

        return redirect()->to('/')->with('message', 'Sistem dikembalikan ke kondisi awal (hanya blok genesis).');
    }

    // ---------------------------------------------------------------

    protected function getQueue(): TransactionQueue
    {
        $queue = session()->get('teachain_queue');

        return $queue instanceof TransactionQueue ? $queue : new TransactionQueue();
    }

    protected function saveQueue(TransactionQueue $queue): void
    {
        session()->set('teachain_queue', $queue);
    }

    protected function getChain(): TeaBlockchain
    {
        $chain = session()->get('teachain_chain');

        return $chain instanceof TeaBlockchain ? $chain : new TeaBlockchain();
    }

    protected function saveChain(TeaBlockchain $chain): void
    {
        session()->set('teachain_chain', $chain);
    }

    /**
     * Role definitions matching the four supply-chain actors from the
     * TeaChain SDD (Bab 3.2): each role's fields become its input form.
     */
    protected function roles(): array
    {
        return [
            'petani' => [
                'label' => 'Petani / Kebun Teh',
                'posisi' => 'Hulu',
                'kodeProdukMode' => 'baru',
                'fields' => [
                    ['key' => 'kodeProduk', 'label' => 'Kode Produk (baru)'],
                    ['key' => 'lokasiKebun', 'label' => 'Lokasi Kebun', 'placeholder' => 'Ciwidey, Jawa Barat'],
                    ['key' => 'varietas', 'label' => 'Varietas Teh', 'placeholder' => 'Assamica'],
                    ['key' => 'ketinggianLahan', 'label' => 'Ketinggian Lahan (mdpl)', 'placeholder' => '1400'],
                    ['key' => 'tanggalPanen', 'label' => 'Tanggal Panen', 'type' => 'date'],
                    ['key' => 'jumlahPanen', 'label' => 'Jumlah Panen (kg)', 'placeholder' => '250'],
                ],
            ],
            'pabrik' => [
                'label' => 'Pabrik Pengolahan',
                'posisi' => 'Pengolah',
                'kodeProdukMode' => 'pilih',
                'fields' => [
                    ['key' => 'kodeProduk', 'label' => 'Kode Produk'],
                    ['key' => 'jenisTeh', 'label' => 'Jenis Teh', 'type' => 'select', 'options' => ['Hijau', 'Hitam', 'Oolong']],
                    ['key' => 'gradeTeh', 'label' => 'Grade Teh', 'placeholder' => 'BOP1'],
                    ['key' => 'beratHasil', 'label' => 'Berat Hasil Olahan (kg)', 'placeholder' => '180'],
                    ['key' => 'tanggalProduksi', 'label' => 'Tanggal Produksi', 'type' => 'date'],
                ],
            ],
            'distributor' => [
                'label' => 'Distributor',
                'posisi' => 'Penyalur',
                'kodeProdukMode' => 'pilih',
                'fields' => [
                    ['key' => 'kodeProduk', 'label' => 'Kode Produk'],
                    ['key' => 'tujuanDistribusi', 'label' => 'Tujuan Distribusi', 'placeholder' => 'Jakarta'],
                    ['key' => 'jumlah', 'label' => 'Jumlah (kg)', 'placeholder' => '170'],
                    ['key' => 'kondisiPenyimpanan', 'label' => 'Kondisi Penyimpanan', 'placeholder' => 'Kering, suhu ruang'],
                    ['key' => 'tanggalKirim', 'label' => 'Tanggal Kirim', 'type' => 'date'],
                ],
            ],
            'retailer' => [
                'label' => 'Retailer / Brand Teh',
                'posisi' => 'Hilir',
                'kodeProdukMode' => 'pilih',
                'fields' => [
                    ['key' => 'kodeProduk', 'label' => 'Kode Produk'],
                    ['key' => 'namaBrand', 'label' => 'Nama Brand / Retailer', 'placeholder' => 'Kedai Daun'],
                    ['key' => 'hargaJual', 'label' => 'Harga Jual (Rp/100g)', 'placeholder' => '35000'],
                    ['key' => 'tanggalJual', 'label' => 'Tanggal Mulai Dijual', 'type' => 'date'],
                ],
            ],
        ];
    }
}
