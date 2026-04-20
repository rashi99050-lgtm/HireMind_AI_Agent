<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$stmt = $conn->prepare("SELECT * FROM candidates WHERE name LIKE ? OR role_applied LIKE ? ORDER BY id DESC");

$searchTerm = "%" . $search . "%";

$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Candidates - HireMind</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f0b1f] text-white min-h-screen p-10">

    <h1 class="text-4xl font-bold mb-8">All Candidates</h1>

    <div class="flex gap-4 mb-8">
        <a
            href="export.php"
            class="bg-green-600 px-5 py-3 rounded-xl font-semibold hover:bg-green-700 transition-all"
        >
            Export CSV
        </a>

        <a 
            href="upload.html" 
            class="bg-[#6063ee] px-5 py-3 rounded-xl font-semibold hover:bg-[#7d80ff] transition-all"
        >
            Add Candidate
        </a>

        <a 
            href="index.html" 
            class="bg-[#1b1435] border border-[#2d2547] px-5 py-3 rounded-xl font-semibold hover:bg-[#241b44] transition-all"
        >
            Back to Home
        </a>
    </div>

    <form method="GET" class="mb-6">
        <input 
            type="text" 
            name="search"
            placeholder="Search by name or role..."
            value="<?php echo $search; ?>"
            class="w-full max-w-md bg-[#1b1435] border border-[#2d2547] rounded-xl px-4 py-3 text-white outline-none"
        >
    </form>

    <?php
    $totalCandidates = $conn->query("SELECT COUNT(*) as total FROM candidates")->fetch_assoc()['total'];
    $totalStrongHire = $conn->query("SELECT COUNT(*) as total FROM candidates WHERE recommendation = 'Strong Hire'")->fetch_assoc()['total'];
    $avgTechnical = $conn->query("SELECT AVG(technical_score) as avg_score FROM candidates")->fetch_assoc()['avg_score'];
    ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-[#1b1435] border border-[#2d2547] rounded-2xl p-6">
            <p class="text-sm text-gray-400 mb-2">Total Candidates</p>
            <h2 class="text-3xl font-bold text-white">
                <?php echo $totalCandidates; ?>
            </h2>
        </div>

        <div class="bg-[#1b1435] border border-[#2d2547] rounded-2xl p-6">
            <p class="text-sm text-gray-400 mb-2">Strong Hires</p>
            <h2 class="text-3xl font-bold text-green-400">
                <?php echo $totalStrongHire; ?>
            </h2>
        </div>

        <div class="bg-[#1b1435] border border-[#2d2547] rounded-2xl p-6">
            <p class="text-sm text-gray-400 mb-2">Average Technical Score</p>
            <h2 class="text-3xl font-bold text-[#a3a6ff]">
                <?php echo $avgTechnical ? round($avgTechnical) : 0; ?>%
            </h2>
        </div>

    </div>

    <p class="text-gray-400 mb-4">
        Showing <?php echo $result->num_rows; ?> candidate(s)
    </p>

    <div class="overflow-x-auto">
        <table class="w-full border border-[#2d2547] rounded-xl overflow-hidden">
            <thead class="bg-[#1b1435]">
                <tr>
                    <th class="p-4 text-left">#</th>
                    <th class="p-4 text-left">Name</th>
                    <th class="p-4 text-left">Email</th>
                    <th class="p-4 text-left">Role</th>
                    <th class="p-4 text-left">Technical</th>
                    <th class="p-4 text-left">Communication</th>
                    <th class="p-4 text-left">Retention</th>
                    <th class="p-4 text-left">Leaving Risk</th>
                    <th class="p-4 text-left">Recommendation</th>
                    <th class="p-4 text-left">Confidence</th>
                    <th class="p-4 text-left">Created</th>
                    <th class="p-4 text-left">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if($result->num_rows > 0) { ?>
                    <?php $serial = 1; ?>
                    <?php while($row = $result->fetch_assoc()) { ?>
                        <tr class="border-t border-[#2d2547] <?php echo ($serial % 2 == 0) ? 'bg-[#141024]' : 'bg-[#1a1430]'; ?> hover:bg-[#241b44] transition-all duration-200">

                            <td class="p-4"><?php echo $serial++; ?></td>
                            <td class="p-4"><?php echo $row['name']; ?></td>
                            <td class="p-4 text-gray-300"><?php echo $row['email']; ?></td>
                            <td class="p-4"><?php echo $row['role_applied']; ?></td>
                            <td class="p-4"><?php echo $row['technical_score']; ?>%</td>
                            <td class="p-4"><?php echo $row['communication_score']; ?>%</td>
                            <td class="p-4"><?php echo $row['retention_score']; ?>%</td>

                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm 
                                    <?php 
                                        if($row['leaving_risk'] == 'Low') echo 'bg-green-500';
                                        elseif($row['leaving_risk'] == 'Medium') echo 'bg-yellow-500';
                                        else echo 'bg-red-500';
                                    ?>">
                                    <?php echo $row['leaving_risk']; ?>
                                </span>
                            </td>

                            <?php
                            $badgeColor = "bg-[#6063ee]";

                            if ($row['recommendation'] == "Strong Hire") {
                                $badgeColor = "bg-green-500";
                            } elseif ($row['recommendation'] == "Hire") {
                                $badgeColor = "bg-blue-500";
                            } elseif ($row['recommendation'] == "Maybe") {
                                $badgeColor = "bg-yellow-500";
                            } elseif ($row['recommendation'] == "Reject") {
                                $badgeColor = "bg-red-500";
                            }
                            ?>

                            <td class="p-4">
                                <span class="<?php echo $badgeColor; ?> px-3 py-1 rounded-full text-sm text-white">
                                    <?php echo $row['recommendation']; ?>
                                </span>
                            </td>

                            <td class="p-4">
                                <span class="bg-[#1b1435] text-[#a3a6ff] px-3 py-1 rounded-full text-sm font-bold border border-[#2d2547]">
                                    <?php echo $row['confidence_score']; ?>%
                                </span>
                            </td>

                            <td class="p-4 text-gray-400">
                                <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                            </td>

                            <td class="p-4 flex gap-2">
                                <a
                                    href="edit.php?id=<?php echo $row['id']; ?>"
                                    class="bg-blue-500 px-4 py-2 rounded-lg text-sm hover:bg-blue-600 transition-all"
                                >
                                    Edit
                                </a>

                                <a 
                                    href="delete.php?id=<?php echo $row['id']; ?>" 
                                    class="bg-red-500 px-4 py-2 rounded-lg text-sm hover:bg-red-600 transition-all"
                                    onclick="return confirm('Are you sure you want to delete this candidate?')"
                                >
                                    Delete
                                </a>
                            </td>

                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="13" class="p-8 text-center text-gray-400">
                            No candidates found
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>