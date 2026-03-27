<?php
$conn = new mysqli("localhost", "root", "", "group_management");

// CREATE TABLE
$conn->query("CREATE TABLE IF NOT EXISTS zones (
    zone_id INT AUTO_INCREMENT PRIMARY KEY,
    zone_name VARCHAR(50),
    brand_id INT,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

// ADD ZONE
$msg = "";
if (isset($_POST['add'])) {
    $name = $_POST['zone_name'];
    $brand = $_POST['brand_id'];

    if ($name == "") {
        $msg = "Zone name required";
    } else {
        $conn->query("INSERT INTO zones (zone_name, brand_id) VALUES ('$name','$brand')");
        header("Location: zone.php");
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("UPDATE zones SET is_active=0 WHERE zone_id=$id");
    header("Location: zone.php");
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['zone_name'];
    $brand = $_POST['brand_id'];

    $conn->query("UPDATE zones SET zone_name='$name', brand_id='$brand' WHERE zone_id=$id");
    header("Location: zone.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Zones</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.container { width:90%; margin:auto; background:white; padding:20px; }
input, select { padding:8px; margin:5px; }
button { padding:8px; }
</style>
</head>
<body>

<div class="container">
<h2>Manage Subzones</h2>

<form method="POST">
    <input type="text" name="zone_name" placeholder="Zone Name">

    <select name="brand_id">
        <option value="">Select Brand</option>
        <?php
        $brands = $conn->query("SELECT * FROM brands WHERE is_active=1");
        while ($b = $brands->fetch_assoc()) {
            echo "<option value='{$b['brand_id']}'>{$b['brand_name']}</option>";
        }
        ?>
    </select>

    <button name="add">Add Zone</button>
</form>

<p style="color:red;"><?php echo $msg; ?></p>

<hr>

<form method="GET">
    <select name="filter_brand">
        <option value="">Filter by Brand</option>
        <?php
        $brands = $conn->query("SELECT * FROM brands WHERE is_active=1");
        while ($b = $brands->fetch_assoc()) {
            echo "<option value='{$b['brand_id']}'>{$b['brand_name']}</option>";
        }
        ?>
    </select>

    <select name="filter_company">
        <option value="">Filter by Company</option>
        <?php
        $chains = $conn->query("SELECT * FROM chains WHERE is_active=1");
        while ($c = $chains->fetch_assoc()) {
            echo "<option value='{$c['chain_id']}'>{$c['company_name']}</option>";
        }
        ?>
    </select>

    <select name="filter_group">
        <option value="">Filter by Group</option>
        <?php
        $groups = $conn->query("SELECT * FROM groups WHERE is_active=1");
        while ($g = $groups->fetch_assoc()) {
            echo "<option value='{$g['group_id']}'>{$g['group_name']}</option>";
        }
        ?>
    </select>

    <button>Filter</button>
</form>

<table border="1" width="100%">
<tr>
<th>ID</th>
<th>Group</th>
<th>Company</th>
<th>Brand</th>
<th>Zone</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php
$where = "";

if (!empty($_GET['filter_brand'])) {
    $where .= " AND z.brand_id=".$_GET['filter_brand'];
}
if (!empty($_GET['filter_company'])) {
    $where .= " AND c.chain_id=".$_GET['filter_company'];
}
if (!empty($_GET['filter_group'])) {
    $where .= " AND g.group_id=".$_GET['filter_group'];
}

$query = "
SELECT z.*, b.brand_name, c.company_name, g.group_name, c.chain_id, g.group_id
FROM zones z
JOIN brands b ON z.brand_id = b.brand_id
JOIN chains c ON b.chain_id = c.chain_id
JOIN groups g ON c.group_id = g.group_id
WHERE z.is_active=1 $where
";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
?>

<tr>
<td><?php echo $row['zone_id']; ?></td>
<td><?php echo $row['group_name']; ?></td>
<td><?php echo $row['company_name']; ?></td>
<td><?php echo $row['brand_name']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['zone_id']; ?>">
<input type="text" name="zone_name" value="<?php echo $row['zone_name']; ?>">
</td>

<td>
<select name="brand_id">
<?php
$brands = $conn->query("SELECT * FROM brands WHERE is_active=1");
while ($b = $brands->fetch_assoc()) {
    $selected = ($b['brand_id'] == $row['brand_id']) ? "selected" : "";
    echo "<option value='{$b['brand_id']}' $selected>{$b['brand_name']}</option>";
}
?>
</select>
<button name="update">Update</button>
</form>
</td>

<td>
<a href="?delete=<?php echo $row['zone_id']; ?>">
<button>Delete</button>
</a>
</td>
</tr>

<?php } ?>
</table>

</div>
</body>
</html>