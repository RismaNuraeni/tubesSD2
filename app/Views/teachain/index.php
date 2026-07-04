<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TeaChain — Traceability Teh Hulu ke Hilir</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#122019; --bg-alt:#182b21; --surface:#1e352a; --line:rgba(237,230,214,0.14);
    --text:#EDE6D6; --text-dim:#9fb0a1; --accent:#C7953F; --accent-soft:rgba(199,149,63,0.16);
    --leaf:#7FA37D; --leaf-soft:rgba(127,163,125,0.16); --danger:#C1543C; --danger-soft:rgba(193,84,60,0.18);
    --radius:14px; --serif:'Fraunces',serif; --sans:'IBM Plex Sans',sans-serif; --mono:'IBM Plex Mono',monospace;
  }
  *{box-sizing:border-box;}
  body{margin:0;background:radial-gradient(ellipse at 15% 0%,rgba(127,163,125,.10),transparent 45%),radial-gradient(ellipse at 85% 15%,rgba(199,149,63,.08),transparent 45%),var(--bg);color:var(--text);font-family:var(--sans);line-height:1.55;}
  .wrap{max-width:1080px;margin:0 auto;padding:0 24px;}
  header.nav{position:sticky;top:0;z-index:50;backdrop-filter:blur(10px);background:rgba(18,32,25,.9);border-bottom:1px solid var(--line);}
  .nav-inner{display:flex;align-items:center;justify-content:space-between;padding:16px 24px;max-width:1080px;margin:0 auto;}
  .wordmark{font-family:var(--serif);font-size:1.25rem;font-weight:600;}
  .wordmark span{color:var(--leaf);}
  .status-pill{font-family:var(--mono);font-size:.72rem;background:var(--surface);border:1px solid var(--line);border-radius:999px;padding:7px 14px;color:var(--text-dim);}
  .hero{padding:56px 0 32px;}
  .eyebrow{font-family:var(--mono);font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--leaf);margin-bottom:14px;}
  h1{font-family:var(--serif);font-weight:600;font-size:clamp(1.9rem,4vw,2.7rem);line-height:1.12;margin:0 0 16px;max-width:760px;}
  h1 em{font-style:italic;color:var(--accent);font-weight:500;}
  .hero p{color:var(--text-dim);max-width:620px;font-size:1rem;}
  .flash{border-radius:10px;padding:12px 16px;margin:18px 0;font-size:.88rem;border:1px solid;}
  .flash.msg{background:var(--leaf-soft);border-color:var(--leaf);color:var(--leaf);}
  .flash.err{background:var(--danger-soft);border-color:var(--danger);color:#ffb9a8;}
  section{padding:48px 0;border-top:1px solid var(--line);}
  .section-num{font-family:var(--mono);font-size:.7rem;color:var(--accent);letter-spacing:.1em;margin-bottom:8px;}
  h2{font-family:var(--serif);font-weight:600;font-size:1.6rem;margin:0 0 10px;}
  .section-desc{color:var(--text-dim);font-size:.94rem;max-width:600px;margin-bottom:24px;}
  details.role-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);margin-bottom:12px;overflow:hidden;}
  details.role-card summary{cursor:pointer;padding:16px 20px;font-family:var(--sans);font-weight:600;list-style:none;display:flex;align-items:center;justify-content:space-between;}
  details.role-card summary::-webkit-details-marker{display:none;}
  details.role-card summary .pos{font-family:var(--mono);font-weight:400;font-size:.72rem;color:var(--text-dim);background:var(--bg-alt);padding:3px 9px;border-radius:999px;}
  details.role-card[open] summary{border-bottom:1px solid var(--line);}
  .role-form{padding:20px;display:grid;grid-template-columns:1fr 1fr;gap:14px;}
  .role-form .full{grid-column:1/-1;}
  @media(max-width:640px){.role-form{grid-template-columns:1fr;}}
  .field{display:flex;flex-direction:column;gap:5px;}
  .field label{font-size:.76rem;color:var(--text-dim);font-weight:500;}
  .field input,.field select{font-family:var(--sans);font-size:.9rem;background:var(--bg-alt);border:1px solid var(--line);border-radius:8px;padding:9px 11px;color:var(--text);}
  .field input:focus,.field select:focus{outline:2px solid var(--accent);outline-offset:1px;}
  .btn{font-family:var(--sans);font-weight:600;font-size:.86rem;padding:10px 18px;border-radius:9px;border:1px solid transparent;cursor:pointer;}
  .btn-primary{background:var(--accent);color:#16210E;}
  .btn-ghost{background:transparent;border-color:var(--line);color:var(--text);}
  .btn-danger{background:var(--danger-soft);border-color:var(--danger);color:#ffb9a8;}
  .panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);padding:24px;}
  .queue-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px;}
  .queue-item{display:flex;align-items:center;gap:12px;background:var(--bg-alt);border:1px solid var(--line);border-radius:9px;padding:10px 14px;font-size:.85rem;}
  .queue-item.front{border-color:var(--leaf);background:var(--leaf-soft);}
  .qpos{font-family:var(--mono);font-size:.7rem;color:var(--text-dim);width:44px;flex:none;}
  .qcode{font-family:var(--mono);color:var(--accent);font-weight:600;}
  .empty-note{color:var(--text-dim);font-size:.85rem;font-style:italic;}
  .chain-list{display:flex;flex-direction:column;gap:14px;}
  .block-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);padding:20px;}
  .block-card.invalid{border-color:var(--danger);background:var(--danger-soft);}
  .block-card.valid-flag{border-color:var(--leaf);}
  .bindex{font-family:var(--mono);font-size:.7rem;color:var(--text-dim);}
  .block-card h4{font-family:var(--serif);font-size:1.1rem;margin:4px 0 10px;}
  .hashline{font-family:var(--mono);font-size:.72rem;color:var(--text-dim);word-break:break-all;margin-bottom:5px;}
  .hashline b{color:var(--text);font-weight:500;}
  .badge{font-family:var(--mono);font-size:.66rem;padding:3px 9px;border-radius:999px;}
  .badge.ok{background:var(--leaf-soft);color:var(--leaf);}
  .badge.bad{background:var(--danger-soft);color:#ffb9a8;}
  .tx-row{font-size:.78rem;color:var(--text-dim);margin:8px 0;padding:10px 12px;background:var(--bg-alt);border-radius:8px;}
  .tx-row b{color:var(--text);}
  .edit-field{display:inline-flex;gap:6px;align-items:center;margin:4px 6px 0 0;}
  .edit-field input{font-family:var(--mono);font-size:.72rem;background:var(--bg);border:1px solid var(--line);border-radius:6px;padding:5px 7px;color:var(--text);width:120px;}
  .edit-field button{font-size:.68rem;padding:5px 9px;border-radius:6px;border:1px solid var(--danger);background:var(--danger-soft);color:#ffb9a8;cursor:pointer;}
  table{width:100%;border-collapse:collapse;font-size:.85rem;}
  th,td{text-align:left;padding:11px 13px;border-bottom:1px solid var(--line);}
  th{font-family:var(--mono);font-size:.68rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-dim);font-weight:500;}
  td.op{font-family:var(--mono);color:var(--accent);}
  td.bigo{font-family:var(--mono);font-weight:600;}
  .trace-step{display:flex;gap:14px;padding:12px 0;border-bottom:1px dashed var(--line);}
  .trace-step:last-child{border-bottom:none;}
  .trace-dot{width:10px;height:10px;border-radius:50%;background:var(--accent);flex:none;margin-top:6px;}
  .trace-role{font-family:var(--mono);font-size:.68rem;color:var(--accent);text-transform:uppercase;letter-spacing:.05em;}
  .trace-title{font-family:var(--serif);font-size:1rem;margin:3px 0 4px;}
  .trace-meta{font-size:.8rem;color:var(--text-dim);}
  form.inline{display:inline;}
  .toolbar{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:18px;}
  footer{padding:36px 0 50px;color:var(--text-dim);font-size:.8rem;border-top:1px solid var(--line);}
</style>
</head>
<body>

<header class="nav">
  <div class="nav-inner">
    <div class="wordmark">Tea<span>Chain</span></div>
    <div class="status-pill"><?= esc($chainCount - 1) ?> blok tersimpan · PHP + CodeIgniter 4</div>
  </div>
</header>

<div class="wrap">

  <section class="hero">
    <div class="eyebrow">Struktur Data Terhubung · Queue · Singly Linked List · Merkle Tree</div>
    <h1>Rantai pasok teh yang <em>tercatat dan tak bisa diubah diam-diam.</em></h1>
    <p>Versi server-side dari TeaChain, dijalankan sepenuhnya dengan PHP di atas CodeIgniter 4. Setiap transaksi, blok, dan hash dihitung nyata di sisi server menggunakan tiga Abstract Data Type: Queue, Singly Linked List, dan Merkle Tree.</p>

    <?php if (session()->getFlashdata('message')): ?>
      <div class="flash msg"><?= esc(session()->getFlashdata('message')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="flash err"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('reset') ?>" style="margin-top:10px;">
      <?= csrf_field() ?>
      <button class="btn btn-ghost" type="submit">Reset sistem ke kondisi awal</button>
    </form>
  </section>

  <section id="input">
    <div class="section-num">01 — Antrean masuk</div>
    <h2>Input transaksi per peran</h2>
    <p class="section-desc">Setiap pelaku rantai pasok mencatat datanya sendiri. Data masuk ke antrean (Queue FIFO) sebelum dikemas menjadi blok.</p>

    <?php foreach ($roles as $key => $role): ?>
      <details class="role-card">
        <summary><span><?= esc($role['label']) ?></span><span class="pos"><?= esc($role['posisi']) ?></span></summary>
        <form class="role-form" method="post" action="<?= site_url('enqueue') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="role" value="<?= esc($key) ?>">
          <?php foreach ($role['fields'] as $field): ?>
            <div class="field <?= $field['key'] === 'kodeProduk' ? '' : '' ?>">
              <label for="<?= esc($key . '_' . $field['key']) ?>"><?= esc($field['label']) ?></label>

              <?php if (($field['type'] ?? '') === 'select'): ?>
                <select id="<?= esc($key . '_' . $field['key']) ?>" name="<?= esc($field['key']) ?>">
                  <?php foreach ($field['options'] as $opt): ?>
                    <option value="<?= esc($opt) ?>"><?= esc($opt) ?></option>
                  <?php endforeach; ?>
                </select>

              <?php elseif ($field['key'] === 'kodeProduk' && ($role['kodeProdukMode'] ?? '') === 'pilih'): ?>
                <select id="<?= esc($key . '_' . $field['key']) ?>" name="kodeProduk">
                  <?php if (empty($knownCodes)): ?>
                    <option value="">(belum ada kode produk — mulai dari form Petani)</option>
                  <?php else: ?>
                    <?php foreach ($knownCodes as $code): ?>
                      <option value="<?= esc($code) ?>"><?= esc($code) ?></option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>

              <?php elseif ($field['key'] === 'kodeProduk'): ?>
                <input type="text" id="<?= esc($key . '_' . $field['key']) ?>" name="kodeProduk" value="<?= esc($suggestedCode) ?>">

              <?php else: ?>
                <input
                  type="<?= esc($field['type'] ?? 'text') ?>"
                  id="<?= esc($key . '_' . $field['key']) ?>"
                  name="<?= esc($field['key']) ?>"
                  placeholder="<?= esc($field['placeholder'] ?? '') ?>">
              <?php endif; ?>
            </div>
          <?php endforeach; ?>

          <div class="full">
            <button class="btn btn-primary" type="submit">Enqueue ke antrean</button>
          </div>
        </form>
      </details>
    <?php endforeach; ?>
  </section>

  <section id="queue">
    <div class="section-num">02 — Queue (FIFO)</div>
    <h2>Antrean transaksi</h2>
    <p class="section-desc"><code>enqueue()</code> menambah di belakang, <code>dequeue()</code> mengambil dari depan — O(1). Commit akan menguras seluruh antrean (<code>drainAll()</code>, O(n)) menjadi satu blok baru.</p>

    <div class="panel">
      <?php if (empty($queue)): ?>
        <p class="empty-note">Antrean kosong — tambahkan transaksi di atas.</p>
      <?php else: ?>
        <ul class="queue-list">
          <?php foreach ($queue as $i => $tx): ?>
            <li class="queue-item <?= $i === 0 ? 'front' : '' ?>">
              <span class="qpos"><?= $i === 0 ? 'front' : '#' . ($i + 1) ?></span>
              <span class="qcode"><?= esc($tx['data']['kodeProduk'] ?? '—') ?></span>
              <span><?= esc($roles[$tx['role']]['label'] ?? $tx['role']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form method="post" action="<?= site_url('commit') ?>" style="margin-top:20px;">
        <?= csrf_field() ?>
        <button class="btn btn-primary" type="submit" <?= empty($queue) ? 'disabled' : '' ?>>Commit ke Blok →</button>
      </form>
    </div>
  </section>

  <section id="rantai">
    <div class="section-num">03 — Singly Linked List</div>
    <h2>Rantai blok TeaChain</h2>
    <p class="section-desc">Setiap BlockNode menyimpan merkleRoot, prevHash, dan hash-nya sendiri. Buka sebuah blok untuk melihat dan mengubah isinya (uji integritas).</p>

    <?php
      $validationByIndex = [];
      if (! empty($validation)) {
          foreach ($validation as $v) {
              $validationByIndex[$v['index']] = $v;
          }
      }
    ?>

    <div class="chain-list">
      <?php foreach ($blocks as $block): ?>
        <?php
          $v = $validationByIndex[$block->index] ?? null;
          $cardClass = '';
          if ($v !== null) {
              $cardClass = $v['ok'] ? 'valid-flag' : 'invalid';
          }
        ?>
        <details class="role-card <?= $cardClass ?>">
          <summary>
            <span class="bindex">BLOK #<?= esc($block->index) ?><?= $block->index === 0 ? ' · genesis' : '' ?></span>
            <?php if ($v !== null): ?>
              <span class="badge <?= $v['ok'] ? 'ok' : 'bad' ?>"><?= $v['ok'] ? 'SAH' : 'TERMANIPULASI' ?></span>
            <?php endif; ?>
          </summary>
          <div style="padding:18px 20px;">
            <div class="hashline"><b>hash</b> <?= esc($block->hash) ?></div>
            <div class="hashline"><b>prevHash</b> <?= esc($block->prevHash) ?></div>
            <div class="hashline"><b>merkleRoot</b> <?= esc($block->merkleRoot) ?></div>
            <?php if ($v !== null && ! $v['ok']): ?>
              <div class="hashline" style="color:var(--danger);">
                <?= ! $v['dataOk'] ? 'Merkle Root hasil hitung ulang tidak cocok — data transaksi termanipulasi.' : (! $v['linkOk'] ? 'prevHash tidak cocok dengan hash blok sebelumnya.' : 'Rantai terputus akibat blok sebelumnya tidak sah.') ?>
              </div>
            <?php endif; ?>

            <p style="font-size:.8rem;color:var(--text-dim);margin:12px 0 6px;"><?= count($block->transactions) ?> transaksi dalam blok ini:</p>

            <?php foreach ($block->transactions as $txIndex => $tx): ?>
              <div class="tx-row">
                <b><?= esc($roles[$tx['role']]['label'] ?? $tx['role']) ?></b> · <?= esc($tx['data']['kodeProduk'] ?? '') ?><br>
                <?php foreach ($tx['data'] as $fkey => $fval): ?>
                  <?php if ($fkey === 'kodeProduk') continue; ?>
                  <form class="edit-field" method="post" action="<?= site_url('tamper') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="blockIndex" value="<?= esc($block->index) ?>">
                    <input type="hidden" name="txIndex" value="<?= esc($txIndex) ?>">
                    <input type="hidden" name="field" value="<?= esc($fkey) ?>">
                    <span><?= esc($fkey) ?>:</span>
                    <input type="text" name="newValue" value="<?= esc($fval) ?>">
                    <button type="submit" title="Ubah nilai ini secara langsung, lalu jalankan validasi rantai">Ubah</button>
                  </form>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </details>
      <?php endforeach; ?>
    </div>

    <div class="toolbar" style="margin-top:20px;">
      <a class="btn btn-primary" href="<?= site_url('/') ?>?validate=1">Validasi rantai (validateChain)</a>
    </div>
  </section>

  <section id="telusuri">
    <div class="section-num">04 — Traceability</div>
    <h2>Telusuri jejak produk</h2>
    <p class="section-desc"><code>searchByProduk()</code> menelusuri seluruh rantai untuk menampilkan jejak satu kode produk secara kronologis, dari hulu ke hilir.</p>

    <div class="panel">
      <form method="get" action="<?= site_url('/') ?>" class="toolbar" style="margin-bottom:0;">
        <select name="kode" style="background:var(--bg-alt);border:1px solid var(--line);border-radius:8px;padding:9px 11px;color:var(--text);font-family:var(--sans);">
          <?php if (empty($knownCodes)): ?>
            <option value="">(belum ada kode produk)</option>
          <?php else: ?>
            <?php foreach ($knownCodes as $code): ?>
              <option value="<?= esc($code) ?>" <?= $traceKode === $code ? 'selected' : '' ?>><?= esc($code) ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
        <button class="btn btn-primary" type="submit">Lacak perjalanan</button>
      </form>

      <?php if ($traceResult !== null): ?>
        <div style="margin-top:20px;">
          <?php if (empty($traceResult)): ?>
            <p class="empty-note">Kode produk ini belum tercatat di blok manapun.</p>
          <?php else: ?>
            <?php foreach ($traceResult as $step): ?>
              <div class="trace-step">
                <div class="trace-dot"></div>
                <div>
                  <div class="trace-role"><?= esc($roles[$step['role']]['posisi'] ?? '') ?> · <?= esc($roles[$step['role']]['label'] ?? $step['role']) ?></div>
                  <div class="trace-title">Blok #<?= esc($step['block']) ?></div>
                  <div class="trace-meta">
                    <?php
                      $parts = [];
                      foreach ($step['data'] as $k => $v) {
                          if ($k === 'kodeProduk') continue;
                          $parts[] = esc($k) . ': ' . esc($v);
                      }
                      echo implode(' · ', $parts);
                    ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section id="kompleksitas">
    <div class="section-num">05 — Referensi</div>
    <h2>Analisis kompleksitas Big-O</h2>
    <p class="section-desc">Sesuai rancangan pada dokumen SDD, Bab 3.3.2.</p>
    <div class="panel" style="overflow-x:auto;">
      <table>
        <thead><tr><th>Operasi</th><th>Struktur data</th><th>Kompleksitas</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td class="op">enqueue() / dequeue()</td><td>Queue</td><td class="bigo">O(1)</td><td>Operasi konstan, tidak bergantung ukuran data</td></tr>
          <tr><td class="op">addBlock()</td><td>Linked List</td><td class="bigo">O(n log n)</td><td>Dominan dari proses build Merkle Tree</td></tr>
          <tr><td class="op">validateChain()</td><td>Linked List</td><td class="bigo">O(n)</td><td>Traverse seluruh rantai satu kali</td></tr>
          <tr><td class="op">getBlockByIndex()</td><td>Linked List</td><td class="bigo">O(n)</td><td>Pencarian linear dari head ke tail</td></tr>
          <tr><td class="op">searchByProduk()</td><td>Linked List</td><td class="bigo">O(n × m)</td><td>n blok, m transaksi per blok</td></tr>
          <tr><td class="op">build() Merkle Tree</td><td>Binary Tree</td><td class="bigo">O(n log n)</td><td>Membangun pohon dari n transaksi</td></tr>
          <tr><td class="op">verify() Merkle Tree</td><td>Binary Tree</td><td class="bigo">O(log n)</td><td>Menelusuri satu path dari leaf ke root</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <footer>
    TeaChain — Prototipe Tugas Besar Struktur Data, 2026 · Risma Nuraeni · Ravina Maryam · Informatika, International Women University
  </footer>
</div>
</body>
</html>
