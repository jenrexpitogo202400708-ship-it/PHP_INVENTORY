<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="container">
    <nav class="nav">
      <div class="nav-logo">
        <h1>My Shop</h1>
      </div>
      <div class="nav-links">
        <a href="">Shop</a>
        <a href="">About</a>
        <a href="">Values</a>
        <a href="">Contacts</a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav>
    <section class="hero">
      <div class="hero-intro">
        <h1>J-Shoes & Sandals</h1>
        <button>Shop Now!</button>
      </div>
      <div class="hero-image">
        <img src="image 100.webp" alt="">
      </div>
    </section>
    <section class="products">


      <?php
      include 'database.php';

      $sql = "SELECT * FROM products";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        // output data of each row
        while ($row = $result->fetch_assoc()) {
          echo "<div class='product'>
                <h4>Name: " . $row["name"] . "</h4>
                <p>Price: " . $row["price"] . "</p>
                <p>Stock: " . $row["stock"] . "</p>
              </div>
          ";
        }
      } else {
        echo "0 results";
      }

      ?>
    </section>
  </div>


</body>

</html>