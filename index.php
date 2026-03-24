<?php
include "db.php";
$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Campus Events</h2>

  <?php if($result->num_rows == 0) { ?>
    <p class="center" style="color:#6b7280;">No events yet. Add from Admin Panel.</p>
  <?php } ?>

  <?php while($row = $result->fetch_assoc()) { ?>
    <div class="event-card">
      <div class="badge">Upcoming</div>

      <h3 class="event-title"><?php echo htmlspecialchars($row['title']); ?></h3>

      <p class="meta">
        <b>Date:</b> <?php echo htmlspecialchars($row['event_date']); ?><br>
        <b>Venue:</b> <?php echo htmlspecialchars($row['venue']); ?>
      </p>

      <div class="actions" style="justify-content:flex-start;margin-top:12px;">
        <a class="btn btn-primary" href="register.php?id=<?php echo $row['id']; ?>">Register</a>
      </div>
    </div>
  <?php } ?>

  <div class="actions">
    <a class="btn btn-outline" href="admin.php">Admin Panel</a>
  </div>
</div>