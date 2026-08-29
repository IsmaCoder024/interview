<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="/build/css/market/marketUpload.css">
    <link rel="stylesheet" href="/build/css/admin/approve.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin approval</title>
</head>
<>
    

    <header>
            <nav class="page">
            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <li><a href="<?php echo e(route('logout')); ?>">Logout</a></li>
            <li><a>Contact us</a></li>
            </nav>
        </header>
    
    <h2>Pending markets.</h2>

    

    <?php $__currentLoopData = $markets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $market): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="advert">

            <li><?php echo e($market->title); ?>.</li>

            <div>
                
            <img src="<?php echo e(asset('storage/' . $market->image_path)); ?>" alt="Advert image here">
            
            <p><?php echo e($market->description); ?>.</p>

            
            </div>

        
        <form method="POST" action = "<?php echo e(route('approve.action', $market->id)); ?>">
        <?php echo csrf_field(); ?>

        <button type="submit" name="approve">Approve</button>

        <button type="button"  name="" class="delete" onclick="showSection()">Delete</button>

        <section class="reason" id="reason">

            <label for="delReason">Why was this deleted?</label>
            <textarea name="delReason"></textarea>
            <button type="submit" name="delete">Submit</button>
        

        </section>

        </form>
        
        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


    <script>
        function showSection(){
            document.getElementById("reason").style.display="block";
        }
    </script>

</body>
</html><?php /**PATH C:\laragon\www\MarketPlace\resources\views/adminApprove.blade.php ENDPATH**/ ?>