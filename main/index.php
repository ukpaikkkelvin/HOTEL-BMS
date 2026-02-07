<?php
 include '../includes/db.php'; 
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
 
<link rel="stylesheet" href="../css/testimonials.css">
<link rel="stylesheet" href="../css/main.css">
<link rel="shortcut icon" href="../assets/images/ChatGPT Image Oct 28, 2025, 10_32_16 AM.png" type="image/x-icon">



 <div class="intro">
    <div class="hero">
         <h1>Welcome to BlueSky Hotel</h1>
          <p>Luxury rooms and comfort await you.</p>
          <a href="rooms.php" class="btn">View All Rooms</a>
    </div>
 </div>
<?php
// function multiply($x,$y){

//   return $x*$y;
  
// }

// echo  multiply(5,60);
?>


<section id="rooms" class="rooms">
  <h2>Our Rooms <i class="fas fa-bed"></i></h2>
  <div class="room-container">
    <?php
    $sql = "SELECT * FROM rooms";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
      echo "
      <div class='room-card'>

              <img src='../assets/images/{$row['image']}' loading='lazy'; alt='{$row['type']}'>

              <h3>{$row['type']}</h3>

              <p>₦".number_format($row['price'])." / night</p>

              <a href='../main/book.php?id={$row['id']}' class='btn'>Book Now</a>
            
        </div>";
    }
    ?>
  </div>
</section>



 <section class="testimonials">
  <h2>Guest Testimonials <i class="fas fa-quote-right"></i></h2>
  
  <div class="testimonial-container">
    <div class="testimonial-card">
      <div class="rating">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p>"Our stay at BlueSky Hotel exceeded all expectations. The staff was incredibly attentive, the room was immaculate, and the facilities were top-notch. We especially enjoyed the infinity pool with its breathtaking views."</p>
      <div class="guest-info" >
        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&h=100&q=80" alt="Guest" loading='lazy'>
        <div>
          <h4>Sarah Johnson</h4>
          <p>Business Traveler</p>
        </div>
      </div>
    </div>
    
    <div class="testimonial-card">
      <div class="rating">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <p>"We celebrated our anniversary at BlueSky Hotel and it was magical. The restaurant prepared a special dinner for us, and the spa treatments were incredibly relaxing. We'll definitely be returning next year!"</p>
      <div class="guest-info">
        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&h=100&q=80" alt="Guest" loading='lazy'>
        <div>
          <h4>Michael & Lisa Thompson</h4>
          <p>Couple</p>
        </div>
      </div>
    </div>
    
    <div class="testimonial-card">
      <div class="rating">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
      </div>
      <p>"Our family vacation was perfect thanks to BlueSky Hotel. The kids loved the swimming pool, while we appreciated the attentive service and convenient location. The rooms were spacious and beautifully designed."</p>
      <div class="guest-info">
        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&h=100&q=80" alt="Guest" loading='lazy'>
        <div>
          <h4>David Rodriguez</h4>
          <p>Family Traveler</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class='next'>

  <h2>our Facilities <i class="fas fa-hotel"></i></h2>
  <div class="facilities-container">
    <div class="facility-card">
      <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=600&q=80" alt="Swimming Pool" loading='lazy'>
      <h3>Infinity Swimming Pool</h3>
      <p>Relax in our rooftop pool with panoramic city views and poolside bar service.</p>
    </div>
    <div class="facility-card">
      <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=600&q=80" alt="Spa & Wellness" loading='lazy'>
      <h3>Spa & Wellness Center</h3>
      <p>Rejuvenate with professional massages, sauna, steam room and beauty treatments.</p>
    </div>
    <div class="facility-card">
      <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=600&q=80" alt="Fitness Center" loading='lazy'>
      <h3>24-Hour Fitness Center</h3>
      <p>State-of-the-art cardio and weight equipment with personal trainers on request.</p>
    </div>
    <div class="facility-card">
      <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=600&q=80" alt="Restaurant" loading='lazy'>
      <h3>Skyline Restaurant</h3>
      <p>Savor international cuisine and local delicacies with breathtaking skyline views.</p>
    </div>
    <div class="facility-card">
      <img src="https://images.unsplash.com/photo-1562664377-709f2c337eb2?auto=format&fit=crop&w=600&q=80" alt="Conference Hall" loading='lazy'>
      <h3>Conference & Banquet Halls</h3>
      <p>Fully-equipped venues for meetings, weddings and events with capacity up to 500 guests.</p>
    </div>
    <div class="facility-card">
      <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=600&q=80" alt="Free Wi-Fi" loading='lazy'>
      <h3>High-Speed Wi-Fi</h3>
      <p>Complimentary ultra-fast internet access throughout the hotel premises.</p>
    </div>
  </div>

</section> 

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

<?php 
include '../includes/footer.php'; 
 ?>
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
</body>
</html>
