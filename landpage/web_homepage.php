<?php 

include("../includes/web_header.php");

?>

<section id="home" class="section active">
    <div class="hero">
        <!-- Carousel Slides -->
        <div class="hero-slides">
            <div class="hero-slide" style="background-image: url('../assets/images/chmsubg2.JPG');"></div>
            <div class="hero-slide" style="background-image: url('../assets/images/chmsubg3.JPG');"></div>
            <div class="hero-slide" style="background-image: url('../assets/images/chmsubg.jpg');"></div>
        </div>

        <!-- Hero Content (Text and Button) -->
        <div class="hero-content">
            <h1>Find Your Ideal Boarding House</h1>
            <h2>Explore a wide range of affordable, safe, and conveniently located boarding houses that suit your <br> lifestyle and budget.
            Whether you're a student, professional, or traveler, we help you<br> discover the perfect place to call home.</h2>
            <a href="bh_catalog.php" style="">
                <button class="get-started" style="">Get Started</button>
            </a>
        </div>
    </div>

    <!-- Message Modal -->
<?php if (!empty($newMessageAlert)) : ?>
    <div class="modal-overlay">
    <div class="modal-content">
        <h2>📩 You Have New Messages</h2>
        <p>It looks like you've received one or more new messages in your inbox.</p> 
        <p>Would you like to check them now or stay on this page?</p>

        <div class="modal-buttons">
            <a href="web_messages.php" class="btn-go">Go to Inbox</a>
            <a href="#" class="btn-cancel" onclick="this.closest('.modal-overlay').style.display='none'; return false;">Cancel</a>
        </div>
    </div>
</div>

<?php endif; ?>


    <!-- Session display -->
    <div style="text-align: center; margin-top: 20px;">
        <?php 
        if (isset($_SESSION['user_id'])) {
            echo '<p style="color: green; font-weight: bold;">Your User ID: ' . htmlspecialchars($_SESSION['user_id']) . '</p>';
        } else {
            echo '<p style="color: red;">You are not logged in.</p>';
        }
        ?>
    </div>

    <!-- Feature Cards -->
    <div class="cards-section">
        <div class="cards-container">
            <div class="card">
                <h3>Search by Location</h3>
                <p>Find boarding houses near your campus</p>
            </div>
            <div class="card">
                <h3>Price Filter</h3>
                <p>Filter by your budget range</p>
            </div>
            <div class="card">
                <h3>Amenities</h3>
                <p>Search by preferred facilities</p>
            </div>
            <div class="card">
                <h3>Ratings</h3>
                <p>View user reviews and ratings</p>
            </div>
           
        </div>
    </div>
</section>
<style>
    .cards-container{
        display:flex;
        justify-content:center;
        gap:50px;
    }

    .card{
        text-align:center;
        border: solid 1px lightgray;
        padding:10px;
        border-radius:20px;
        width: 200px;
        position:relative;
    }
    .card h3{
        margin-bottom:20px;
        padding-bottom:10px;
        border-bottom:solid gray 1px;
    }

    

</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    let currentSlide = 0;
    const slideInterval = 5000;

    if (slides.length > 0) {
        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (i === index) {
                    slide.classList.add('active');
                }
            });
        }

        showSlide(currentSlide);

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        setInterval(nextSlide, slideInterval);
    }
});
</script>

<style>

    .get-started{
        background-color: orange; width: 200px; margin-top: 20px;border:none;border-radius:20px;font-size:20px;padding:10px;transition:1s;cursor:pointer;
    }
    .get-started:hover{
        scale:1.1;
        color:white;
        background-color:darkorange;
    }

    .hero-content h1{
        font-size:50px;
    }

    .hero-content h2{
        font-size:35px;
    }

    .hero-content{
        line-height: 1.5;
    }
    .hero {
        height: 70dvh;
        position: relative; /* Crucial for positioning slides and content */
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding: 1rem;
        overflow: hidden; /* Hide parts of slides that might overflow during transition */
    }

    .hero-slides {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1; /* Slides are at the bottom layer */
        object-fit: cover;
    }

    .hero-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        opacity: 0; /* All slides are initially invisible */
        transition: opacity 1s ease-in-out; /* Smooth fade transition */
    }

    .hero-slide.active {
        opacity: 1; /* The active slide is visible */
    }

    .hero-slide::before { /* This creates the dark overlay for EACH slide */
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5));
        z-index: 2; /* Overlay is above the image, but below the text content */
        object-fit: cover;
    }

    .hero-content {
        position: relative; /* Ensure it's on top of slides */
        z-index: 3; /* Content is on the top-most layer */
    }

    @media only screen and (max-width: 700px){
        .hero-content h2{
            font-size:20px;
        }

        .hero-content h1{
            font-size:40px;
            margin-bottom:20px;
        }


    }

    @media only screen and (max-width: 600px){


    }

    @media only screen and (max-width: 450px){
        .hero{
            height: 30dvh;
        }

        .hero-content h2{
            font-size:12px;
        }

        .hero-content h1{
            font-size:20px;
            margin-bottom:20px;
        }

        .get-started{
            font-size:10px;
            width:100px;
        }

    }
</style>