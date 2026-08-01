<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Food Item — BiteSwift</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center p-6">

    <div class="bg-gray-800 p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-700">
        <h2 class="text-2xl font-bold mb-6 text-fuchsia-500">Add New Item to Menu</h2>

        <form action="add_item.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold mb-1 text-gray-300">Item Title</label>
                <input type="text" name="title" required class="w-full bg-gray-700 border border-gray-600 rounded-lg p-2.5 text-sm focus:outline-none focus:border-fuchsia-500">
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1 text-gray-300">Category</label>
                <select name="category" class="w-full bg-gray-700 border border-gray-600 rounded-lg p-2.5 text-sm focus:outline-none focus:border-fuchsia-500">
                    <option value="burger">Burger</option>
                    <option value="pizza">Pizza</option>
                    <option value="drinks">Drinks</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1 text-gray-300">Price ($)</label>
                <input type="number" step="0.01" name="price" required class="w-full bg-gray-700 border border-gray-600 rounded-lg p-2.5 text-sm focus:outline-none focus:border-fuchsia-500">
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1 text-gray-300">Image URL</label>
                <input type="url" name="image" required class="w-full bg-gray-700 border border-gray-600 rounded-lg p-2.5 text-sm focus:outline-none focus:border-fuchsia-500" placeholder="https://images.unsplash.com/...">
            </div>

            <div>
                <label class="block text-xs font-semibold mb-1 text-gray-300">Description</label>
                <textarea name="description" rows="3" required class="w-full bg-gray-700 border border-gray-600 rounded-lg p-2.5 text-sm focus:outline-none focus:border-fuchsia-500"></textarea>
            </div>

            <button type="submit" class="w-full bg-fuchsia-600 hover:bg-fuchsia-700 text-white font-bold py-3 rounded-lg text-sm transition-colors mt-2">
                Save Item to Database
            </button>
        </form>
    </div>

</body>
</html>