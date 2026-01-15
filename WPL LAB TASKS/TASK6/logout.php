<?php
include "header.php";
?>

<div style="display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:60vh; text-align:center; padding:20px;">
    <h2 style="color:#333; font-size:28px; margin-bottom:15px;">Logged Out Successfully</h2>

    <p style="font-size:16px; color:#555; max-width:400px;">
        You have been logged out of your account. Thank you for visiting.
    </p>

    <a href="product.php" 
       style="display:inline-block; margin-top:20px; padding:12px 25px; 
              background-color:#5b21b6; color:white; text-decoration:none; border-radius:6px; 
              font-weight:bold; transition: background-color 0.3s;">
        Go Back to Products
    </a>
</div>

<script>
    // Add hover effect to the button
    const btn = document.querySelector('a');
    btn.addEventListener('mouseenter', () => btn.style.backgroundColor = '#7c3aed');
    btn.addEventListener('mouseleave', () => btn.style.backgroundColor = '#5b21b6');
</script>

<?php
include "footer.php";
?>
