<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/homepage.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="A simple marketplace connecting customers, sellers, and administrators in one place.">
    <title>MarketPlace | Home</title>
</head>

<body>



    <div class="header">
        <nav class="page">
            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <li><a href="<?php echo e(route('register')); ?>">Signup</a></li>
            <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
            <li><a href="<?php echo e(route('about')); ?>">About</a></li>
            <li><a href="">Contact</a></li>
            <li><a href="">Feedbacks</a></li>


        </nav>

        <nav class="serviceSelect">
            <li><a class="explore" href="#roles">Explore now</a></li>
            <nav class="services">
                <li><a href="<?php echo e(route('display')); ?>">Customer</a></li>
                <li><a href="<?php echo e(route('upload')); ?>">Seller</a></li>
                <li><a href="<?php echo e(route('admin')); ?>">Admin</a></li>

            </nav>

        </nav>

    </div>







    <diV class="note">
        <p class="eyebrow">Modern marketplace for everyone</p>
        <h1>Still catching up with the digital world?<br></h1>
        <div class="fingertips">
            <!-- <img src="<?php echo e(asset('images/pexels-karolina-grabowska.jpg')); ?>" alt="Customer shopping with a phone">
            <img src="<?php echo e(asset('images/pexels-danbuilds-633409.jpg')); ?>" alt="Online shopping delivery scene">
            <img src="<?php echo e(asset('images/pexels-ifreestock-585752.jpg')); ?>" alt="Digital marketplace experience">
            <img src="<?php echo e(asset('images/pexels-danbuilds-633409.jpg')); ?>" alt="Marketplace service highlight">
            <img src="<?php echo e(asset('images//PSX_20240716_200731.jpg')); ?>" alt="Marketplace branding image">
            <img src="<?php echo e(asset('images/pexels-danbuilds-633409.jpg')); ?>" alt="Marketplace feature image"> -->

            <div>
                <p>We bring the marketplace right to your fingertips; simple, smart, and seamless.</p>
            </div>


        </div>
    </diV>



    <br><br>






    <div class="tray" id="roles">
        <p>
            Are you a retailer struggling to connect with your customers?<br>
            <span>Don't worry, we've got you covered.</span><br><br>
            Are you a buyer missing that personal touch with your favorite retailers?<br>
            <span>Say less. We are making it personal.</span>
        </p>
        <!-- <img src="<?php echo e(asset('images/pexels-karolina.jpg')); ?>"> -->
    </div>

</body>

</html><?php /**PATH C:\laragon\www\MarketPlace\resources\views/homepage.blade.php ENDPATH**/ ?>