<?php
 include '../includes/db.php'; 
 include '../includes/header.php'; 
 
 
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
<?php 
include '../includes/footer.php'; 
 ?>
</body>
</html>
