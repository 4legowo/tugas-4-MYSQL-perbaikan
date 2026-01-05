<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Booking Lapangan</title>
</head>
<body>
    <h2>Form Booking Lapangan</h2>


    <?php if (isset($_SESSION['pesan'])): ?>
        <p style="color: green;"><?php echo $_SESSION['pesan']; unset($_SESSION['pesan']); ?></p>
    <?php endif; ?>


    <?php if (isset($_SESSION['error'])): ?>
        <p style="color: red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <form action="proses_booking.php" method="POST">
        <label>Pilih Lapangan:</label><br>
        <select name="lapangan" required>
            <option value="Futsal">Futsal</option>
            <option value="Badminton">Badminton</option>
            <option value="Basket">Basket</option>
        </select><br><br>

        <label>Nama Lengkap:</label><br>
        <input type="text" name="nama_user" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Tanggal Main:</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label>Jam Main:</label><br>
        <input type="time" name="jam" required><br><br>

        <button type="submit" name="submit">Simpan Booking</button>
    </form>
</body>
</html>