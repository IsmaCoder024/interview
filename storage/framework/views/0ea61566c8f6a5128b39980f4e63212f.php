<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/build/css/admin/login.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <div class="admin">
        
    <li class="home"><a href="<?php echo e(route('home')); ?>">Home</a></li>

    <?php if(session('logError')): ?>
            <div class="logError">
                <?php echo e(session('logError')); ?>

            </div>
            <?php endif; ?>

    <form method="POST" action =" <?php echo e(route('admin.log')); ?> ">
    <?php echo csrf_field(); ?>
    
    <input type="text" name="email" placeholder="Email"></input><br><br>

    <input type="password" name="password" placeholder="Password"></body><br><br>

    <button type="submit">Continue</button>
    </form>

    </div>
</body>
</html><?php /**PATH C:\laragon\www\MarketPlace\resources\views/adminLogin.blade.php ENDPATH**/ ?>