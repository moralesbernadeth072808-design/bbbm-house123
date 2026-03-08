<?php
session_start();
include "../db.php";


if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'tenant'){
    header("Location: ../auth/login.php");
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$tenant_id = $_SESSION['user']['id'];
$msg = "";

if(isset($_GET['book']) && isset($_GET['id'])){
    $property_id = $_GET['id'];

    $check = $conn->query("SELECT * FROM bookings WHERE property_id='$property_id' AND status='approved'");
    if($check->num_rows>0){
        $msg = "<span style='color:red;'>This property has already been booked.</span>";
    } else {
        $conn->query("INSERT INTO bookings (property_id, tenant_id, status) VALUES ('$property_id', '$tenant_id', 'pending')");
        $msg = "<span style='color:green;'>Property booking request sent successfully!</span>";
    }
}


if(isset($_POST['pay'])){
    $booking_id = $_POST['booking_id'];
    $amount     = $_POST['amount'];

    $conn->query("INSERT INTO payments (tenant_id, property_id, amount) 
                  SELECT tenant_id, property_id, '$amount' FROM bookings WHERE id='$booking_id'");
    $msg = "<span style='color:green;'>Payment added successfully!</span>";
}

$totalProperties = $conn->query("SELECT COUNT(*) as total FROM properties WHERE status='vacant'")->fetch_assoc()['total'];
$myBookingsCount = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE tenant_id='$tenant_id'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tenant Dashboard</title>
<style>
body{
    margin:0;
    font-family:Arial;
    background: url('../assets/balay2.jpg') no-repeat center center fixed;
    background-size: cover;
}
.nav{
    background:#2c3e50;
    padding:15px;
}
.nav a{
    color:white;
    margin-right:15px;
    text-decoration:none;
    font-weight:bold;
}
.nav a:hover{
    color:yellow;
}
.container{
    padding:20px;
}
.card{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-right:10px;
    margin-bottom:10px;
    display:inline-block;
    width:300px;
    vertical-align:top;
}
.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}
.card-body{
    padding:10px;
}
button{
    padding:6px 12px;
    border:none;
    background:#2c3e50;
    color:white;
    border-radius:4px;
    cursor:pointer;
}
button:hover{
    background:#34495e;
}
.booked{
    background:red;
    color:white;
    padding:4px;
    margin:4px 0;
    text-align:center;
    font-weight:bold;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}
th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th{
    background:#222;
    color:white;
}
.profile-card{
    width:50%;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    text-align:center;
}
.profile-pic{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #3498db;
    margin-bottom:15px;
}
.price{
    font-weight:bold;
    color:#2c3e50;
}
</style>
</head>
<body>

<div class="nav" style="display:flex; justify-content:space-between; align-items:center;">
    <div style="display:flex; align-items:center; gap:15px;">
        <img src="../assets/logo.png" alt="Logo" style="width:80px; height:80px; border-radius:50%; object-fit:cover;">
        <h2 style="margin:0; color:white; font-size:28px;">BBBM RENTAL HOUSE</h2>
    </div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="dashboard.php?page=properties">Available Properties</a>
        <a href="dashboard.php?page=my_bookings">My Bookings (<?= $myBookingsCount ?>)</a>
        <a href="dashboard.php?page=payments">Payments</a>
        <a href="dashboard.php?page=profile">Profile</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
<?php if($msg) echo "<p>$msg</p>"; ?>


<?php if($page=='home'){ ?>
    <div class="card" style="width:100%">
        <h2>Welcome <?= htmlspecialchars($_SESSION['user']['fullname']) ?>!</h2>
        <p>Total Available Properties: <b><?= $totalProperties ?></b></p>
        <p>Your Bookings: <b><?= $myBookingsCount ?></b></p>
    </div>
<?php } ?>


<?php if($page=='properties'){ 
    $properties = $conn->query("SELECT * FROM properties ORDER BY id DESC");
    if($properties->num_rows>0){
        while($p=$properties->fetch_assoc()){
            $checkBooked = $conn->query("SELECT * FROM bookings WHERE property_id='{$p['id']}' AND status='approved'");
            $isBooked = ($checkBooked->num_rows>0);
            ?>
            <div class="card">
                <?php if($p['photo']!=""){ echo "<img src='../assets/uploads/{$p['photo']}'>"; } ?>
                <?php if($isBooked){ echo "<div class='booked'>This property has been booked</div>"; } ?>
                <div class="card-body">
                    <h3><?= htmlspecialchars($p['district']) ?>, <?= htmlspecialchars($p['city']) ?></h3>
                    <p class='price'>₱ <?= $p['price'] ?></p>
                    <p><?= htmlspecialchars($p['address']) ?></p>
                    <a href="dashboard.php?page=view_property&id=<?= $p['id'] ?>"><button>View Property</button></a>
                </div>
            </div>
        <?php }
    } else { echo "<p>No available properties.</p>"; }
} ?>

<?php if($page=='view_property' && isset($_GET['id'])){
    $id = $_GET['id'];
    $p = $conn->query("SELECT * FROM properties WHERE id='$id'")->fetch_assoc();
    if($p){
        $checkBooked = $conn->query("SELECT * FROM bookings WHERE property_id='{$p['id']}' AND status='approved'");
        $isBooked = ($checkBooked->num_rows>0);
        $mapAddress = urlencode($p['address'] . ", " . $p['district'] . ", " . $p['city']);
        ?>
        <div class="card" style="width:100%">
            <?php if($p['photo']!=""){ echo "<img src='../assets/uploads/{$p['photo']}'>"; } ?>
            <div class="card-body">
                <h2><?= htmlspecialchars($p['district']) ?>, <?= htmlspecialchars($p['city']) ?></h2>
                <p><b>Type:</b> <?= htmlspecialchars($p['type']) ?></p>
                <p><b>Rooms:</b> <?= $p['rooms'] ?> | Bedrooms: <?= $p['bedrooms'] ?> | Living Room: <?= $p['livingroom'] ?> | Kitchen: <?= $p['kitchen'] ?> | Bathroom: <?= $p['bathroom'] ?></p>
                <p><b>Address:</b> <?= htmlspecialchars($p['address']) ?></p>
                <p><b>Description:</b> <?= htmlspecialchars($p['description']) ?></p>
                <p class='price'><b>Price:</b> ₱ <?= $p['price'] ?></p>

                <?php if($isBooked){ ?>
                    <div class='booked'>This property has been booked</div>
                <?php } else { ?>
                    <a href='dashboard.php?page=properties&book=1&id=<?= $p['id'] ?>'><button>Book Property</button></a>
                <?php } ?>

                <div style="margin-top:15px;">
                    <h3>Property Location:</h3>
                    <iframe
                        width="100%" 
                        height="300" 
                        style="border:0" 
                        loading="lazy" 
                        allowfullscreen
                        src="https://www.google.com/maps?q=<?= $mapAddress ?>&output=embed">
                    </iframe>
                </div>
            </div>
        </div>
<?php } } ?>

<?php if($page=='my_bookings'){ 
    $bookings = $conn->query("SELECT b.id AS booking_id, b.status, p.* 
                              FROM bookings b 
                              JOIN properties p ON p.id=b.property_id 
                              WHERE b.tenant_id='$tenant_id' 
                              ORDER BY b.id DESC");
    if($bookings->num_rows>0){ ?>
        <table>
            <tr>
                <th>Property</th>
                <th>District</th>
                <th>City</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
            <?php while($b=$bookings->fetch_assoc()){ ?>
                <tr>
                    <td><?= htmlspecialchars($b['address']) ?></td>
                    <td><?= htmlspecialchars($b['district']) ?></td>
                    <td><?= htmlspecialchars($b['city']) ?></td>
                    <td>₱ <?= $b['price'] ?></td>
                    <td><?= ucfirst($b['status']) ?></td>
                </tr>
            <?php } ?>
        </table>
<?php } else { echo "<p>No bookings yet.</p>"; } } ?>


<?php if($page=='payments'){ 
    $payments = $conn->query("
        SELECT b.id AS booking_id, p.address, p.price, b.status, IFNULL(SUM(pay.amount),0) AS total_paid 
        FROM bookings b 
        JOIN properties p ON p.id=b.property_id 
        LEFT JOIN payments pay ON pay.property_id=p.id AND pay.tenant_id=b.tenant_id 
        WHERE b.tenant_id='$tenant_id' AND b.status='approved' 
        GROUP BY b.id
    ");
    if($payments->num_rows>0){ ?>
        <table>
            <tr>
                <th>Property</th>
                <th>Price</th>
                <th>Total Paid</th>
                <th>Balance</th>
                <th>Pay</th>
            </tr>
            <?php while($p=$payments->fetch_assoc()){ 
                $balance = $p['price'] - $p['total_paid'];
            ?>
            <tr>
                <td><?= htmlspecialchars($p['address']) ?></td>
                <td>₱ <?= $p['price'] ?></td>
                <td>₱ <?= $p['total_paid'] ?></td>
                <td>₱ <?= $balance ?></td>
                <td>
                    <?php if($balance>0){ ?>
                        <form method="POST" style="display:inline-block">
                            <input type="hidden" name="booking_id" value="<?= $p['booking_id'] ?>">
                            <input type="number" name="amount" max="<?= $balance ?>" required>
                            <button type="submit" name="pay">Pay</button>
                        </form>
                    <?php } else { echo "Fully Paid"; } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
<?php } else { echo "<p>No payments available.</p>"; } } ?>

<!-- PROFILE -->
<?php if($page=='profile'){ 
    $photo = !empty($_SESSION['user']['photo']) 
        ? "../assets/uploads/".$_SESSION['user']['photo'] 
        : "https://via.placeholder.com/120";
?>
<div class="profile-card">
    <img src="<?= $photo ?>" class="profile-pic">
    <h2>Your Profile</h2>
    <p><b>Name:</b> <?= htmlspecialchars($_SESSION['user']['fullname']) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
    <p><b>Contact:</b> <?= htmlspecialchars($_SESSION['user']['phone']) ?></p>
</div>
<?php } ?>

</div>
</body>
</html>