<?php
include 'db.php';

$id = (int) $_GET['id'];

$result = $conn->query("SELECT * FROM candidates WHERE id = $id");

if (!$result || $result->num_rows == 0) {
    die("Candidate not found");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Candidate</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0b1f] text-white min-h-screen p-10">

    <h1 class="text-4xl font-bold mb-8">Edit Candidate</h1>

    <form action="update.php" method="POST" class="space-y-6 max-w-2xl">

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div>
            <label class="block mb-2 text-sm text-[#a3a6ff]">Full Name</label>
            <input 
                type="text" 
                name="name" 
                value="<?php echo htmlspecialchars($row['name']); ?>" 
                class="w-full p-4 rounded-xl bg-[#1b1435] border border-[#2d2547] outline-none"
                required
            >
        </div>

        <div>
            <label class="block mb-2 text-sm text-[#a3a6ff]">Email Address</label>
            <input 
                type="email" 
                name="email" 
                value="<?php echo htmlspecialchars($row['email']); ?>" 
                class="w-full p-4 rounded-xl bg-[#1b1435] border border-[#2d2547] outline-none"
                required
            >
        </div>

        <div>
            <label class="block mb-2 text-sm text-[#a3a6ff]">Role Applied</label>
            <input 
                type="text" 
                name="role_applied" 
                value="<?php echo htmlspecialchars($row['role_applied']); ?>" 
                class="w-full p-4 rounded-xl bg-[#1b1435] border border-[#2d2547] outline-none"
                required
            >
        </div>

        <button 
            type="submit" 
            class="bg-[#6063ee] hover:bg-[#7b7df5] px-6 py-3 rounded-xl font-semibold transition-all"
        >
            Update Candidate
        </button>

    </form>

</body>
</html>