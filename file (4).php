<h1>Dashboard Overview</h1>
<div style="display:flex;gap:20px;">
    <div style="background:white;padding:20px;border-radius:8px;flex:1;box-shadow:0 2px 5px #ccc;"><h3>Customers</h3><h2><?= $$conn->query("SELECT COUNT(*) FROM customers")->fetch_row()[0] ?></h2></div>
    <div style="background:white;padding:20px;border-radius:8px;flex:1;box-shadow:0 2px 5px #ccc;"><h3>Total Rooms</h3><h2><?= $$conn->query("SELECT COUNT(*) FROM rooms")->fetch_row()[0] ?></h2></div>
    <div style="background:white;padding:20px;border-radius:8px;flex:1;box-shadow:0 2px 5px #ccc;"><h3>Active Bookings</h3><h2><?= $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0] ?></h2></div>
</div>
