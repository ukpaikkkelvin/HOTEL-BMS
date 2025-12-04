<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bluesky Hotel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    * {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif;}
    body {
      /* background:#f8f9fa; */
    }
    nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 37px;
  background: #ffffffff;
  backdrop-filter: blur(5px);
  position: fixed;
  width: 100%;
  z-index: 1000;
  box-shadow:0px 2px 10px rgba(41, 41, 42, 0.37);
}

.logo {
  font-size: 1.5rem;
  font-weight: 600;
  color: #007bff;
}
.logo span {
  color: #000;
}

ul {
  list-style: none;
  display: flex;
  gap: 30px;
}
ul a {
  text-decoration: none;
  color: #333;
  font-weight: 500;
  transition: color 0.3s;
}
ul a:hover {
  color: #007bff;
}

    .intro {
        background:#062148d8;
         color:white; 
         text-align:center; 
         padding:30px; 
         height:102vh; 
         display:flex; 
         justify-content:center; 
         align-items:center; 
         flex-direction:column;
         border-bottom-left-radius:10px;
         border-bottom-right-radius:10px;
         z-index: 5;
         /* contain: content; */
        }
        .intro::before{
          content:'';
          background:url(../assets/images/restaurant-hall-with-leather-armchairs-french-windows.jpg) center/cover;
          width:100%;
          height:100%;
          position:absolute;
          z-index: -1;
           border-bottom-left-radius:10px;
         border-bottom-right-radius:10px;
        }
    .hero {
      margin-top: 45px;
        text-align:center;
        padding:40px 20px;
        /* border: 2px solid black; */
        /* background:white; */
        height:60vh;
         display:flex;
         justify-content:center;
         align-items:center; 
         flex-direction:column;

         .btn{
          margin-top: 13px;
         }
    
    }
    .hero h1 {
      color:#0047ab; 
      margin-bottom:10px;
      font-size: 40px;
    }
    .rooms {
      max-width:1000px; 
      margin:50px auto;
       padding:20px;
      }
      .rooms h2{
         text-align: center;
         color: #0047ab;
         margin-bottom: 40px;
         font-size: 32px;
         font-weight: 600;
      }

    .room-container {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); 
      gap:20px;
    }
    .room-card {
      background:white; 
      border-radius:10px; 
      box-shadow:0 0 10px rgba(0,0,0,0.1); 
      overflow:hidden; 
      text-align:center;
    }
    .room-card img {
      width:100%;
      height:200px; 
      object-fit:cover;
    }
    .room-card h3 {
      margin:10px 0;
    }
    .room-card p {
      color:#333;
    }
    .btn {
      display:inline-block; 
      background:#0047ab; 
      color:white; 
      padding:10px 20px; 
      border-radius:6px; 
      text-decoration:none; 
      margin:10px 0;
    }
    .btn:hover {
      background:#003580;
    }
    
    footer {
      text-align:center;
       padding:15px;
       background:#0047ab; 
      color:white;
       width:100%; 
      margin-top:40px; 
      
    }

    .next{
      background:#fff;
      width:100%;
      height:50vh;

    }
    .prof{
      width:40px;
      height:40px;
      border:2px solid #0077cc;
      color:#0077cc;
      float:right;
      border-radius:50%;
      display:grid;
      place-content:center;
      cursor:pointer;
    }

    .prof:hover{
background:#0077cc;
color:#fff;
    }

    
  </style>
</head>
<body>

<nav>
  <ul>
    <li><a href="../main/index.php">Home</a></li>
    <li><a href="../main/rooms.php">View Rooms</a></li>
    <li><a href="../main/contact.php">Contact</a></li>
  </ul>

 

  <a href="../main/profile.php">
      <div class="prof" title="User Profile">
     <i class="fa fa-user" aria-hidden="true" ></i>
  </div>
  </a>
</nav>

<script>
  // Basic reveal-on-scroll using IntersectionObserver
  (function() {
    const selectors = [
      '.intro', '.hero', '.rooms', '.room-card', '.testimonials', '.testimonial-card',
      '.next', '.facilities-container', '.facility-card', '.profile-card', '.bookings-card',
      '.content', 'section', '.table-wrap', 'table'
    ];
    const nodes = Array.from(document.querySelectorAll(selectors.join(',')));
    nodes.forEach(el => el.classList.add('reveal'));

    const io = ('IntersectionObserver' in window)
      ? new IntersectionObserver(entries => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('in-view');
              // Optional: unobserve after revealing once
              io.unobserve(entry.target);
            }
          });
        }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 })
      : null;

    if (io) { nodes.forEach(el => io.observe(el)); }
    else { nodes.forEach(el => el.classList.add('in-view')); }
  })();
</script>