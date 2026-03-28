<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Companion Cicle</title>
    <script type="module" src="https://gradio.s3-us-west-2.amazonaws.com/5.20.0/gradio.js"></script>
    <!-- font awesome cdn link-->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    

    <?php session_start(); 
    ?>
    <div id="user-info">
    <?php if (isset($_SESSION['user'])):
     ?>
       <a href="logout.php" class="btn">Logout</a>
        <div id="user-icon"><?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?></div>
    <?php else: ?>
        <button onclick="document.getElementById('loginForm').style.display='block'">Login</button>
    <?php endif; ?>
</div>


    <script>
        function registerPopup() {
            let email = document.getElementById("email").value;
            fetch("check_user.php?email=" + email)
            .then(response => response.text())
            .then(data => {
                if (data === "no_account") {
                    alert("No account found! Registering...");
                    window.location.href = "register.html";
                }
            });
        }
    </script>

<script>
    function loginUser() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    fetch("login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "email=" + encodeURIComponent(email) + "&password=" + encodeURIComponent(password)
    })
    .then(response => response.text())
    .then(data => {
        console.log("Login response:", data); // Log response in console
        if (data === "success") {
            window.location.reload();
        } else if (data === "wrong_password") {
            alert("Incorrect password!");
        } else if (data === "no_account") {
            registerPopup();
        } else {
            alert("Error: " + data); // Show any unexpected errors
        }
    })
    .catch(error => {
        console.error("Error in login fetch:", error);
        alert("Failed to connect to server.");
    });
}

</script>
    
<script>
    document.getElementById("logout-btn").addEventListener("click", function() {
        fetch("logout.php").then(() => window.location.reload());
    });
</script>
    
</head>
<!--custom css file link   -->
<link rel="stylesheet" href="css/style.css">

<body>

  
    <!--header section starts-->>
    <header class="header">
    <a href="#" class="logo"><i class="fa fa-handshake-simple"></i>Companion Circle</a>
    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#chats">Chats</a>
        <a href="#aboutus">About Us</a>
        <a href="#myguide">My Guide</a>
        <a href="#review">Review</a>
    </nav>

    <!-- User Info Section -->
    <div class="icons" style="display: flex; align-items: center; gap: 10px;">
        <?php if (isset($_SESSION['user'])): ?>
            <a href="profile.php" title="View Profile">
                <div id="user-icon" style="
                    width: 40px;
                    height: 40px;
                    background-color: #2F4F4F;
                    color: white;
                    font-weight: bold;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 50%;
                    font-size: 20px;
                ">
                    <?php echo strtoupper(substr($_SESSION['user'], 0, 1)); ?>
                </div>
            </a>
            <button id="logout-btn" style="
                background-color: #ffd700;
                color: white;
                border: none;
                border-radius: 5px;
                padding: 5px 10px;
                cursor: pointer;
            ">Logout</button>
        <?php else: ?>
            <div class="login-btn" id="login-btn">
                <a href="login.html" class="login-btn">Login</a>
            </div>
        <?php endif; ?>
    </div>
</header>

    <!--header section ends-->
    <!--home section starts-->

    <section class="home" id="home">

        <div class="content">
            <h3>Companion Circle</h3>
            <p>Companionship is not about time spent together, but the comfort of knowing someone is there for you.</p>
            <a href="register.html" class="btn" >Register here </a>
        </div>

    </section>
    <!--home section ends-->

   <!--chats section starts-->
   <section class="chats" id="chats">
    <h1 class="heading">Our <span>Chats</span></h1>
    <div class="box-container">

        <div class="box">
            <img src="cep_images/cc2.jpg" alt="" width="280px" height="280px">
            <h3>Chat with AI</h3>
            <p>Your AI companion is here!</p>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="https://taeshka-mycompanion.hf.space" class="btn">Chat</a>
            <?php else: ?>
                <a href="#" class="btn" style="pointer-events: none; opacity: 0.5;" onclick="alert('Please login to chat.')">Chat</a>
            <?php endif; ?>
        </div>

        <div class="box">
            <img src="cep_images/companion&activities.jpg" alt="" width="280px" height="280px">
            <h3>Chat with Friends </h3>
            <p>Come on let's chat!!</p>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="real_time_chat_app/index.php" class="btn">Chat</a>
            <?php else: ?>
                <a href="#" class="btn" style="pointer-events: none; opacity: 0.5;" onclick="alert('Please login to chat.')">Chat</a>
            <?php endif; ?>
        </div>    

    </div>
</section>

    <!--chats section ends-->

    <!--aboutus section starts-->

    <section class="aboutus" id="aboutus">

        <h1 class="heading"><span>About Us</span></h1>

        <div class=" swiper aboutus-slider">

            <div class="swiper-wrapper">

                <div class="swiper-slide box">
                    <img src="cep_images/security.jpg" alt="" width="280px" height="280px">
                    <h3>Help in Security</h3>
                    <a href="#" class="btn">Click Here</a>
                </div>

                <div class="swiper-slide box">
                    <img src="cep_images/health.jpg" alt="" width="280px" height="280px">
                    <h3>Health Awarness</h3>
                    <a href="#" class="btn">Click Here</a>
                </div>

                <div class="swiper-slide box">
                    <img src="cep_images/companion&activities.jpg" alt="" width="280px" height="280px">
                    <h3>Companion & Activities</h3>
                    <a href="#" class="btn">Click Here</a>
                </div>

                <div class="swiper-slide box">
                    <img src="cep_images/food&nutrition.jpg" alt="" width="280px" height="280px">
                    <h3>Food & Nutrition</h3>
                    <a href="#" class="btn">Click Here</a>
                </div>
            </div>
        </div>
    </section>

    <!--aboutus section ends-->
    <!--myguide section starts-->

    <section class="myguide" id="myguide">

        <h1 class="heading">MY<span>Guide</span></h1>

        <div class=" swiper myguide-slider">

            <div class="swiper-wrapper">

                <div class="swiper-slide box">
                   <p> <h1>1️⃣ Register/Login</h1>

                         <h2>  1. Click on the "Register Here" button on the homepage.<br>
                          2. If you already have an account, click "Login" and enter your details.</h2></p>
                </div>

                <div class="swiper-slide box">
                   <p><h1>2️⃣ Chat with AI Companion</h1>

                                   <h2>1.Go to the "Chats" section.<br>
                                        2.Click on "Chat with AI" to start a conversation.<br>
                                            3.You can chat in English or Marathi!</h2></p>
                </div>

                <div class="swiper-slide box">
                 <p><h1>3️⃣ Chat with Friends</h1>

                                <h2>1.Click on "Chat with Friends" to connect with people.<br>
                                        2.Join discussions and find companionship.</h2></p>
                </div>

                <div class="swiper-slide box">
                    <p><h1>6️⃣ Give Feedback</h1>

<h2>Help us improve! <br>Click on the "Feedback" button in the footer to share your experience.</h2>
</p>
                </div>
            </div>
        </div>
    </section>
    <!--categories section ends-->

    <!--review section starts-->

   <section class="review" id="review">  

        <h1 class="heading">Customer's <span>Review</span></h1>

        <div class="swiper review-slider">

            <div class="swiper-wrapper">
                <div class="swiper-slide box">
                    <p>Idea is totally useful for senior citizens, may it lack for other perspectives but main drawback is our isolation and your idea will help us to overcome it.</p>
                    <h3>Asha Shinde</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <div class="swiper-slide box">
                    <p>Whenever I feel lonely and want to talk to anyone then your app idea helps people like us to communicate with others and with AI too.</p>
                    <h3>Bhimrao Kadam</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <i class="far fa-star"></i>
                    </div>
                </div>

                <div class="swiper-slide box">
                    <p>With the help of AI feature idea it's feels like we have our lifetime friend close to us.</p>
                    <h3>Pushpa Kamble </h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <div class="swiper-slide box">
                    <p>It is very nice to talk with machines feels like we are also part of this tech world.</p>
                    <h3>Yeshwant Shinde</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <div class="swiper-slide box">
                    <p>It is available in many languages so doesn't create any language barrier for me as I have done my education only till 5th. But it helped me to a learn a lot through this app. Hats off to the team for making this app.</p>
                    <h3>Shreyas Nair</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--review section ends-->


    <!--footer section starts-->

    <section class="footer">

        <div class="box-container">

            <div class="box">

                <h3> Companion Circle <i class="fas fa-handshake-simple"></i> </h3>
                <p>In the circle of companionship, no one walks alone—every hand held is a heart touched...</p>
                <div class="share">
                    <a href="#" class="fab fa-facebook-f"></a>
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-instagram"></a>
                    <a href="#" class="fab fa-linkedin"></a>
                </div>
            </div>

            <div class="box">

                <h3>Contact Info </h3>
                <a href="#" class="links"> <i class="fas fa-phone"></i> +91 9867885433</a>
                <a href="#" class="links"> <i class="fas fa-phone"></i> +91 9867885431</a>
                <a href="#" class="links"> <i class="fas fa-envelope"></i> xyz@gmail.com</a>
                <a href="#" class="links"> <i class="fas fa-map-marker-alt"></i> Pune,India- 411001</a>
            </div>

            <div class="box">

                <h3>Quick Links</h3>
                <a href="#home" class="links"> <i class="fas fa-arrow-right"></i> Home</a>
                <a href="#chats" class="links"> <i class="fas fa-arrow-right"></i> Chats</a>
                <a href="#aboutus" class="links"> <i class="fas fa-arrow-right"></i> About Us</a>
                <a href="#myguide" class="links"> <i class="fas fa-arrow-right"></i> My Guide</a>
                <a href="#review" class="links"> <i class="fas fa-arrow-right"></i> Review</a>
            </div>

            <div class="box">

                <h3>FeedBack</h3>
                <p>Please take a moment to give feedback for this app idea.</p>
                <a href="https://forms.gle/ipnh7EpoHeLxCCXB6" class="btn">FeedBack</a>
            </div>
        </div>

    
    </section>

    <!--footer section ends-->




    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!--custom js file link -->
    <script src="js/script.js"></script>
            
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const logoutBtn = document.getElementById("logout-btn");
        if (logoutBtn) {
            logoutBtn.addEventListener("click", function () {
                fetch("logout.php")
                    .then(() => {
                        window.location.href = "demo.php"; 
                    })
                    .catch(error => {
                        console.error("Logout failed:", error);
                    });
            });
        }
    });
</script>




</body>

</html>

