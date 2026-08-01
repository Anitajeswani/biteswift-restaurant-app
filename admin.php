<?php
// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "biteswift_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add Item
if (isset($_POST['add_item'])) {
    $title       = $_POST['title'];
    $category    = $_POST['category'];
    $description = $_POST['description'];
    $price       = $_POST['price'];
    $image       = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO menu_items (title, category, description, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $title, $category, $description, $price, $image);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

// Handle Delete Item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM menu_items WHERE id = $id");
    header("Location: admin.php");
    exit();
}

// Fetch All Items
$result = $conn->query("SELECT * FROM menu_items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BiteSwift — Admin Portal</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #080c14;
      color: #f3f4f6;
    }
    .glass-card {
      background: rgba(19, 27, 46, 0.6);
      backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .gradient-button {
      background: linear-gradient(135deg, #d946ef 0%, #8b5cf6 100%);
    }
  </style>
</head>
<body class="p-6 md:p-12 min-h-screen">

  <div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10 pb-6 border-b border-gray-800">
      <div>
        <h1 class="text-3xl font-black text-white tracking-tight">Menu Manager</h1>
        <p class="text-xs text-gray-400 mt-1">Control and update your store catalog in real-time</p>
      </div>
      <a href="index.html" class="px-5 py-2.5 rounded-xl glass-card text-xs font-bold text-gray-300 hover:text-white flex items-center gap-2">
        <i data-lucide="external-link" class="w-4 h-4"></i> View Main Site
      </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
      
      <!-- Add Item Form -->
      <div class="lg:col-span-1">
        <div class="glass-card rounded-2xl p-6 sticky top-8">
          <h2 class="text-lg font-extrabold text-white mb-4 flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-5 h-5 text-fuchsia-400"></i> Add New Dish
          </h2>

          <form action="admin.php" method="POST" class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-gray-400 mb-1">Dish Name</label>
              <input type="text" name="title" required placeholder="e.g. Cheesy Smash Burger" class="w-full px-4 py-2.5 rounded-xl bg-gray-900 border border-gray-800 text-xs text-white focus:outline-none focus:border-fuchsia-500">
            </div>

            <div>
              <label class="block text-xs font-semibold text-gray-400 mb-1">Category</label>
              <select name="category" required class="w-full px-4 py-2.5 rounded-xl bg-gray-900 border border-gray-800 text-xs text-white focus:outline-none focus:border-fuchsia-500">
                <option value="burger">Burger</option>
                <option value="pizza">Pizza</option>
                <option value="drinks">Drinks / Beverages</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-semibold text-gray-400 mb-1">Price ($)</label>
              <input type="number" step="0.01" name="price" required placeholder="12.99" class="w-full px-4 py-2.5 rounded-xl bg-gray-900 border border-gray-800 text-xs text-white focus:outline-none focus:border-fuchsia-500">
            </div>

            <div>
              <label class="block text-xs font-semibold text-gray-400 mb-1">Image URL</label>
              <input type="url" name="image" required placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2.5 rounded-xl bg-gray-900 border border-gray-800 text-xs text-white focus:outline-none focus:border-fuchsia-500">
            </div>

            <div>
              <label class="block text-xs font-semibold text-gray-400 mb-1">Description</label>
              <textarea name="description" rows="3" required placeholder="Short description about ingredients..." class="w-full px-4 py-2.5 rounded-xl bg-gray-900 border border-gray-800 text-xs text-white focus:outline-none focus:border-fuchsia-500"></textarea>
            </div>

            <button type="submit" name="add_item" class="w-full py-3 rounded-xl gradient-button text-white font-bold text-xs tracking-wide shadow-lg shadow-fuchsia-500/20">
              Save Dish to Database
            </button>
          </form>
        </div>
      </div>

      <!-- Items List Table -->
      <div class="lg:col-span-2">
        <div class="glass-card rounded-2xl p-6">
          <h2 class="text-lg font-extrabold text-white mb-6">Current Menu Items</h2>

          <div class="space-y-4">
            <?php while ($row = $result->fetch_assoc()): ?>
              <div class="flex items-center justify-between p-4 rounded-xl bg-gray-900/60 border border-gray-800/80 gap-4">
                <div class="flex items-center gap-4">
                  <img src="<?php echo $row['image']; ?>" class="w-14 h-14 rounded-xl object-cover" alt="Food">
                  <div>
                    <h3 class="font-bold text-white text-sm"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <div class="flex items-center gap-3 mt-1">
                      <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-fuchsia-500/20 text-fuchsia-400 border border-fuchsia-500/30">
                        <?php echo htmlspecialchars($row['category']); ?>
                      </span>
                      <span class="text-xs font-bold text-emerald-400">$<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                  </div>
                </div>

                <a href="admin.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this dish?')" class="p-2.5 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition-colors">
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                </a>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>