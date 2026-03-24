<?php
include "db.php";

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $date = $_POST['date'];
    $venue = $_POST['venue'];

    $conn->query("INSERT INTO events(title,event_date,venue)
                  VALUES('$title','$date','$venue')");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Add Event</h2>

  <form method="post">
      <label>Event Title</label>
      <input type="text" name="title" placeholder="Eg: Hackathon 2026" required>

      <label>Date</label>
      <input type="date" name="date" required>

      <label>Venue</label>
      <input type="text" name="venue" placeholder="Eg: Main Auditorium" required>

      <div class="actions">
        <button class="btn btn-primary" name="add">Add Event</button>
        <a class="btn btn-outline" href="index.php">Go to Events</a>
      </div>
  </form>

  <p class="center" style="color:#6b7280;font-size:13px;margin-top:10px;">
    Admin panel: create campus events
  </p>
</div>