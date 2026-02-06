<?php
// Отримуємо поточний шлях для підсвічування активної сторінки
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="cabinet-sidebar">
    <div class="user-info">
        <div class="user-avatar">
            <?php echo getInitials($user['name']); ?>
        </div>
        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
        <p class="user-role"><?php echo htmlspecialchars($user['role']); ?></p>
    </div>
    
    <nav class="cabinet-nav">
        <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
            <i class="icon-dashboard"></i> Дашборд
        </a>
        <a href="profile.php" class="nav-item <?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
            <i class="icon-profile"></i> Профіль
        </a>
        <a href="exam.php" class="nav-item <?php echo $current_page == 'exam.php' ? 'active' : ''; ?>">
            <i class="icon-exam"></i> Екзамен
        </a>
        <a href="payment.php" class="nav-item <?php echo $current_page == 'payment.php' ? 'active' : ''; ?>">
            <i class="icon-payment"></i> Оплата
        </a>
        <a href="certificate.php" class="nav-item <?php echo $current_page == 'certificate.php' ? 'active' : ''; ?>">
            <i class="icon-certificate"></i> Сертифікат
        </a>
        <a href="../logout.php" class="nav-item logout">
            <i class="icon-logout"></i> Вийти
        </a>
    </nav>
</div> 