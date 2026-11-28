<?php
require_once "db.php";
include 'includes/header.php';

// Handle Search and Filters
$search_query = "";
$filter_type = "All";
$filter_location = "All";
$filter_category = "All";

if (isset($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
}
if (isset($_GET['type']) && $_GET['type'] != 'All') {
    $filter_type = $_GET['type'];
}
if (isset($_GET['location']) && $_GET['location'] != 'All') {
    $filter_location = mysqli_real_escape_string($conn, $_GET['location']);
}
if (isset($_GET['category']) && $_GET['category'] != 'All') {
    $filter_category = mysqli_real_escape_string($conn, $_GET['category']);
}

// Build the SQL query
$sql = "SELECT items.*, users.name as reporter_name 
        FROM items 
        JOIN users ON items.user_id = users.id 
        WHERE 1=1";

if (!empty($search_query)) {
    $sql .= " AND (items.title LIKE '%$search_query%' OR items.description LIKE '%$search_query%')";
}
if ($filter_type === 'Lost' || $filter_type === 'Found') {
    $sql .= " AND items.type = '$filter_type'";
}
if ($filter_location !== 'All') {
    $sql .= " AND items.location = '$filter_location'";
}
if ($filter_category !== 'All') {
    $sql .= " AND items.category = '$filter_category'";
}

$sql .= " ORDER BY items.created_at DESC";
$result = mysqli_query($conn, $sql);

// Get unique locations for the dropdown
$loc_query = mysqli_query($conn, "SELECT DISTINCT location FROM items WHERE location IS NOT NULL AND location != '' ORDER BY location ASC");
?>

    <main style="padding: 40px 8%; min-height: 70vh;">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; flex-wrap: wrap; gap: 20px;">
            <div>
                <h1 style="color: var(--deep-blue); margin: 0;">Browse Items</h1>
                <p class="muted" style="margin-top: 5px;">See what the community has lost or found.</p>
            </div>
            
            <!-- Search & Filters (With Live Filtering) -->
            <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                
                <select name="type" onchange="this.form.submit()" style="padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-family: inherit;">
                    <option value="All" <?php if($filter_type == 'All') echo 'selected'; ?>>All Types</option>
                    <option value="Lost" <?php if($filter_type == 'Lost') echo 'selected'; ?>>Lost Items</option>
                    <option value="Found" <?php if($filter_type == 'Found') echo 'selected'; ?>>Found Items</option>
                </select>

                <select name="category" onchange="this.form.submit()" style="padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-family: inherit;">
                    <option value="All" <?php if($filter_category == 'All') echo 'selected'; ?>>All Categories</option>
                    <option value="Electronics" <?php if($filter_category == 'Electronics') echo 'selected'; ?>>Electronics</option>
                    <option value="Documents" <?php if($filter_category == 'Documents') echo 'selected'; ?>>Documents</option>
                    <option value="Bags" <?php if($filter_category == 'Bags') echo 'selected'; ?>>Bags</option>
                    <option value="Keys" <?php if($filter_category == 'Keys') echo 'selected'; ?>>Keys/Wallets</option>
                    <option value="Clothing" <?php if($filter_category == 'Clothing') echo 'selected'; ?>>Clothing</option>
                    <option value="Other" <?php if($filter_category == 'Other') echo 'selected'; ?>>Other</option>
                </select>
                
                <select name="location" onchange="this.form.submit()" style="padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-family: inherit;">
                    <option value="All" <?php if($filter_location == 'All') echo 'selected'; ?>>All Locations</option>
                    <?php 
                    // Reset the pointer so the options load correctly
                    mysqli_data_seek($loc_query, 0); 
                    while($loc = mysqli_fetch_assoc($loc_query)): 
                    ?>
                        <option value="<?php echo htmlspecialchars($loc['location']); ?>" <?php if($filter_location == $loc['location']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($loc['location']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <input type="text" name="search" placeholder="Search items..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 10px; border-radius: 8px; border: 1px solid #ccc; width: 200px;">
                <button type="submit" class="button" style="padding: 10px 20px;">Search</button>
                
                <a href="browse_items.php" class="button button-light" style="padding: 10px 20px; border-color: #ccc; color: #555;" title="Clear Filters">Clear</a>
            </form>

            <!-- Hide Report Button from Admins -->
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'member'): ?>
                <a href="/salone-lost-found/report_item.php" class="button">+ Report New Item</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <p class="success" style="max-width: 600px;">Your item has been successfully reported and is now live!</p>
        <?php endif; ?>

        <!-- Items Grid -->
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="items-grid">
                <?php while($item = mysqli_fetch_assoc($result)): ?>
                    <article class="item-card">
                        
                        <!-- Check if image is a web link or local file -->
                        <?php 
                        $image_src = (strpos($item['image'], 'http') === 0) ? $item['image'] : '/salone-lost-found/uploads/' . $item['image'];
                        if (empty($item['image']) || $item['image'] === 'default_item.png') {
                            echo '<div class="item-image" style="display: flex; align-items: center; justify-content: center; background: #e9ecef;">
                                    <span style="color: #adb5bd; font-size: 3rem;">📦</span>
                                  </div>';
                        } else {
                            echo '<img src="' . htmlspecialchars($image_src) . '" alt="Item Image" class="item-image">';
                        }
                        ?>

                        <div class="item-content">
                            <?php if ($item['type'] === 'Lost'): ?>
                                <span class="badge badge-lost">Lost Item</span>
                            <?php else: ?>
                                <span class="badge badge-found">Found Item</span>
                            <?php endif; ?>

                            <?php if ($item['status'] === 'Resolved'): ?>
                                <span class="badge" style="background: #eee; color: #555; margin-left: 5px;">Resolved</span>
                            <?php endif; ?>

                            <h3 class="item-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="item-desc">
                                <?php echo htmlspecialchars(substr($item['description'], 0, 80)) . (strlen($item['description']) > 80 ? '...' : ''); ?>
                            </p>
                            
                            <div class="item-meta">
                                <span>📍 <?php echo htmlspecialchars($item['location'] ? $item['location'] : 'Unknown'); ?></span>
                                <span>👤 <?php echo htmlspecialchars($item['reporter_name']); ?></span>
                                <span>📦 <?php echo htmlspecialchars($item['category'] ?? 'Other'); ?></span>
                            </div>
                            
                            <div style="margin-top: 15px;">
                                <a href="/salone-lost-found/item_details.php?id=<?php echo $item['id']; ?>" class="button button-light" style="width: 100%; padding: 10px; font-size: 0.9rem;">View Details</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 14px; border: 1px solid #e0e8f1;">
                <h2 style="color: var(--muted); font-size: 2rem;">No items found.</h2>
                <p class="muted">Try adjusting your search or filter settings.</p>
            </div>
        <?php endif; ?>
    </main>

<?php include 'includes/footer.php'; ?>