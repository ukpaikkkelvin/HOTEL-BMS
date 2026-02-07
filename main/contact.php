<?php
include '../includes/header.php';

$sent = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $message = $_POST['message'] ?? '';

  $recipient = 'support@bluewavehotel.example';
  $subject = 'Contact Message from ' . $name;
  $headers = "From: {$email}\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8\r\n";
  $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";

  $sent = @mail($recipient, $subject, $body, $headers);
}
?>

<link rel="stylesheet" href="../css/main.css">
<style>
  :root { --bg:#fff; --fg:#111; --muted:#666; --card:#fff; --border:#e1e4e8; --brand:#0047ab; --shadow:0 10px 30px rgba(0,0,0,.06); }
  :root.dark { --bg:#0f172a; --fg:#e5e7eb; --muted:#97a3b6; --card:#111827; --border:#1f2937; --brand:#60a5fa; --shadow:0 10px 30px rgba(0,0,0,.25); }
  .contact-wrapper { padding: 120px 20px 100px; max-width: 1200px; margin: 0 auto; color: var(--fg); }
  .contact-grid { display: grid; gap: 24px; grid-template-columns: 1fr; }
  @media (min-width: 992px) { .contact-grid { grid-template-columns: 2fr 1fr; } }
  .card { background: var(--card); border-radius: 12px; box-shadow: var(--shadow); padding: 24px; border: 1px solid var(--border); }
  .contact-header h2 { font-size: 28px; color: var(--brand); margin-bottom: 6px; }
  .contact-sub { color: var(--muted); margin-bottom: 12px; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  label { font-weight: 600; color: var(--fg); }
  input, textarea, select { width: 100%; padding: 10px 12px; border: 1px solid var(--border); background: var(--bg); color: var(--fg); border-radius: 8px; font-size: 14px; }
  textarea { resize: vertical; }
  .info-item { display: flex; align-items: center; gap: 10px; color: var(--fg); margin: 6px 0; }
  .info-item i { color: var(--brand); }
  .muted { color: var(--muted); }
  .actions { display:flex; gap:10px; flex-wrap:wrap; align-items:center }
  .btn.primary { background: var(--brand); color:#fff; }
  .badge { display:inline-block; padding:4px 8px; border-radius:999px; border:1px solid var(--border); color: var(--muted); font-size:12px; }
  .web3-grid { display:grid; grid-template-columns: 1fr; gap:12px; }
  @media (min-width: 600px) { .web3-grid { grid-template-columns: 1fr 1fr; } }
  .table { width:100%; border-collapse:collapse; }
  .table td, .table th { border-bottom:1px solid var(--border); padding:8px; }
</style>

<section class="content reveal contact-wrapper">
  <div class="contact-grid">
    
    
    <div class="card">
      <div class="contact-header">
        <h2>Contact Us</h2>
        <p class="contact-sub">We’d love to hear from you. Send us a message and we’ll get back to you.</p>
      </div>

      <?php if ($sent !== null): ?>
        <div class="alert <?= $sent ? 'success' : 'error' ?>" role="alert" style="margin: 10px 0 16px;">
          <?= $sent ? 'Your message has been sent.' : 'Unable to send message at this time.' ?>
        </div>
      <?php endif; ?>

      <form method="post" style="display:grid; gap:12px;">
        <div class="form-row">
          <div>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="John Doe">
          </div>
          <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="john@example.com">
          </div>
        </div>
        <div>
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" placeholder="How can we help?"></textarea>
        </div>
        <button type="submit" class="btn primary" style="justify-self:start;">Send Message</button>
      </form>
    </div>

    <aside class="card" aria-label="Contact information">
      <h3 style="margin-bottom: 10px;">Contact Information</h3>
      <p class="muted" style="margin-bottom: 8px;">Reach us directly via any of the channels below.</p>
      <div class="info-item"><i class="fa fa-envelope"></i><span>support@bluewavehotel.example</span></div>
      <div class="info-item"><i class="fa fa-twitter"></i><span>@BlueSkyHotel</span></div>
      <div class="info-item"><i class="fa fa-link"></i><span>blueskyhotel.eth</span></div>
      <hr style="border:none; border-top:1px solid var(--border); margin: 12px 0;" />
      <p class="muted">Office hours: Mon–Fri, 9am–6pm WAT</p>
      <h3 style="margin:14px 0 8px;">About</h3>
      <p class="muted">Premium hospitality with modern amenities, secure bookings, and responsive support.</p>
    </aside>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/ethers@6.10.0/dist/ethers.min.js"></script>
<script>
  (function(){
    const qs = s => document.querySelector(s);
    const root = document.documentElement;
    const toggleTheme = qs('#toggleTheme');
    if (toggleTheme) toggleTheme.addEventListener('click', () => { root.classList.toggle('dark'); });
    const connectBtn = qs('#connectBtn');
    const sendBtn = qs('#sendBtn');
    const encryptBtn = qs('#encryptBtn');
    const statusEl = qs('#status');
    const txInfoEl = qs('#txInfo');
    const ensInput = qs('#ensOrAddress');
    const chainSelect = qs('#chainSelect');
    const contractAddressInput = qs('#contractAddress');
    const gasPreset = qs('#gasPreset');
    const messageInput = qs('#web3Message');
    let browserProvider = null;
    let signer = null;
    let encrypted = null;
    const abi = [
      { "type":"event","name":"MessageStored","anonymous":false,
        "inputs":[
          {"name":"sender","type":"address","indexed":true},
          {"name":"ens","type":"string","indexed":false},
          {"name":"ciphertext","type":"bytes","indexed":false},
          {"name":"iv","type":"bytes","indexed":false},
          {"name":"meta","type":"string","indexed":false}
        ]
      },
      { "type":"function","name":"storeMessage","stateMutability":"nonpayable",
        "inputs":[
          {"name":"ens","type":"string"},
          {"name":"ciphertext","type":"bytes"},
          {"name":"iv","type":"bytes"},
          {"name":"meta","type":"string"}
        ],
        "outputs":[]
      }
    ];
    async function connect(){
      if (!window.ethereum) { if(statusEl) statusEl.textContent = 'No wallet found'; return; }
      browserProvider = new ethers.BrowserProvider(window.ethereum);
      await browserProvider.send('eth_requestAccounts', []);
      signer = await browserProvider.getSigner();
      const net = await browserProvider.getNetwork();
      if(statusEl) statusEl.textContent = 'Connected ' + net.chainId + ' ' + (await signer.getAddress());
    }
    async function resolveEns(name){
      try {
        if (!name) return null;
        if (name.endsWith('.eth')) {
          const provider = ethers.getDefaultProvider('mainnet');
          const addr = await provider.resolveName(name);
          return addr;
        }
        if (ethers.isAddress(name)) return name;
        return null;
      } catch(e){ return null; }
    }
    async function encrypt(){
      const text = messageInput ? (messageInput.value || '') : '';
      if (!text) { if(statusEl) statusEl.textContent = 'Enter a message'; return; }
      const enc = new TextEncoder().encode(text);
      const key = await crypto.subtle.generateKey({ name:'AES-GCM', length:256 }, true, ['encrypt','decrypt']);
      const iv = crypto.getRandomValues(new Uint8Array(12));
      const buf = await crypto.subtle.encrypt({ name:'AES-GCM', iv }, key, enc);
      const rawKey = await crypto.subtle.exportKey('raw', key);
      const keyHex = '0x' + Array.from(new Uint8Array(rawKey)).map(b=>b.toString(16).padStart(2,'0')).join('');
      const ctHex = '0x' + Array.from(new Uint8Array(buf)).map(b=>b.toString(16).padStart(2,'0')).join('');
      const ivHex = '0x' + Array.from(iv).map(b=>b.toString(16).padStart(2,'0')).join('');
      encrypted = { ctHex, ivHex, keyHex };
      if(txInfoEl) txInfoEl.innerHTML = '<div class="muted">Encryption key:</div><div style="word-break:break-all">'+encrypted.keyHex+'</div>';
      if(statusEl) statusEl.textContent = 'Encrypted';
    }
    async function send(){
      if (!signer) { if(statusEl) statusEl.textContent = 'Connect wallet'; return; }
      const n = ensInput ? ensInput.value.trim() : '';
      const addr = await resolveEns(n);
      const ens = n;
      if (!addr) { if(statusEl) statusEl.textContent = 'Invalid ENS or address'; return; }
      const chainId = parseInt(chainSelect.value, 10);
      const targetContract = contractAddressInput.value.trim();
      if (!ethers.isAddress(targetContract)) { if(statusEl) statusEl.textContent = 'Set contract address'; return; }
      const network = await browserProvider.getNetwork();
      if (Number(network.chainId) !== chainId) {
        try { await window.ethereum.request({ method:'wallet_switchEthereumChain', params:[{ chainId: '0x'+chainId.toString(16) }] }); } catch(e){}
      }
      const contract = new ethers.Contract(targetContract, abi, signer);
      const meta = JSON.stringify({ to: addr, ts: Date.now(), gas: gasPreset.value });
      const plain = messageInput ? (messageInput.value || '') : '';
      let ct = '0x';
      let iv = '0x';
      if (encrypted) { ct = encrypted.ctHex; iv = encrypted.ivHex; }
      else {
        const enc = new TextEncoder().encode(plain);
        ct = '0x' + Array.from(enc).map(b=>b.toString(16).padStart(2,'0')).join('');
        iv = '0x';
      }
      let overrides = {};
      if (gasPreset.value === 'fast') { overrides.maxPriorityFeePerGas = ethers.parseUnits('2', 'gwei'); }
      if (gasPreset.value === 'slow') { overrides.maxPriorityFeePerGas = ethers.parseUnits('0.2', 'gwei'); }
      try {
        const populated = await contract.storeMessage.populateTransaction(ens, ct, iv, meta);
        const est = await browserProvider.estimateGas(populated);
        if(statusEl) statusEl.textContent = 'Estimated gas ' + est.toString();
        const tx = await contract.storeMessage(ens, ct, iv, meta, overrides);
        if(statusEl) statusEl.textContent = 'Submitting ' + tx.hash;
        const rec = await tx.wait();
        if(txInfoEl) txInfoEl.innerHTML = '<div>Confirmed in block '+rec.blockNumber+'</div>' + '<div><a target="_blank" rel="noopener" href="'+explorerLink(chainId, tx.hash)+'">View Transaction</a></div>';
      } catch(e){ if(statusEl) statusEl.textContent = 'Error sending'; }
    }
    function explorerLink(chainId, hash){
      if (chainId === 1) return 'https://etherscan.io/tx/'+hash;
      if (chainId === 11155111) return 'https://sepolia.etherscan.io/tx/'+hash;
      if (chainId === 137) return 'https://polygonscan.com/tx/'+hash;
      return '#';
    }
    if (connectBtn) connectBtn.addEventListener('click', connect);
    if (encryptBtn) encryptBtn.addEventListener('click', encrypt);
    if (sendBtn) sendBtn.addEventListener('click', send);
  })();
</script>
</html>
