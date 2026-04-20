<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM candidates WHERE id = $id");
$candidate = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>HireMind | Intelligence Analysis</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #0c0819;
    color: #eae1ff;
}
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
.glass-card {
    background: rgba(27, 20, 53, 0.6);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(163, 166, 255, 0.1);
}
.score-gradient {
    background: conic-gradient(#a3a6ff 92%, #1b1435 0);
}
</style>
</head>

<body class="min-h-screen pt-20 flex flex-col">

<header class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-8 h-20 bg-[#100b20]/70 backdrop-blur-2xl">
    <div class="text-2xl font-black tracking-tighter text-[#eae1ff]">HireMind</div>
</header>

<main class="flex-grow container mx-auto px-6 py-10 max-w-7xl">

    <div class="flex justify-between items-end mb-10">
        <div>
            <h1 class="text-4xl font-black tracking-tight text-white mb-2">Analysis Results</h1>
            <p class="text-[#afa7c3] text-sm">
                Deep AI intelligence scan for <?php echo $candidate['role_applied']; ?> position
            </p>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-8">

        <div class="col-span-12 lg:col-span-4 space-y-8">

            <div class="glass-card rounded-3xl p-8 flex flex-col items-center text-center">
                <div class="relative w-48 h-48 mb-6">
                    <div class="score-gradient w-full h-full rounded-full flex items-center justify-center p-4">
                        <div class="bg-[#100b20] w-full h-full rounded-full flex flex-col items-center justify-center">
                            <span class="text-5xl font-black text-white">
                                <?php echo $candidate['technical_score']; ?>%
                            </span>
                            <span class="text-[#a3a6ff] text-xs font-bold uppercase tracking-widest">Hiring Score</span>
                        </div>
                    </div>

                    <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 bg-[#c180ff] text-white text-[10px] font-black px-4 py-1 rounded-full whitespace-nowrap">
                        <?php echo strtoupper($candidate['recommendation']); ?>
                    </div>
                </div>

                <div class="w-full space-y-6">
                    <div class="flex justify-between items-center px-2">
                        <div class="flex flex-col items-start">
                            <span class="text-2xl font-bold text-white">
                                <?php echo $candidate['retention_score']; ?>%
                            </span>
                            <span class="text-[#afa7c3] text-[10px] uppercase tracking-wider">Retention Probability</span>
                        </div>

                        <div class="h-8 w-px bg-[#4a445c]/30"></div>

                        <div class="flex flex-col items-end">
                            <span class="text-2xl font-bold text-[#ff6daf]">
                                <?php echo $candidate['leaving_risk']; ?>
                            </span>
                            <span class="text-[#afa7c3] text-[10px] uppercase tracking-wider">Churn Risk</span>
                        </div>
                    </div>

                    <div class="space-y-4">

                        <div class="space-y-2">
                            <div class="flex justify-between text-xs font-bold uppercase text-[#afa7c3]">
                                <span>Technical Score</span>
                                <span class="text-[#a3a6ff]"><?php echo $candidate['technical_score']; ?>%</span>
                            </div>
                            <div class="h-1.5 w-full bg-[#1b1435] rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#6063ee] to-[#a3a6ff]" style="width: <?php echo $candidate['technical_score']; ?>%"></div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex justify-between text-xs font-bold uppercase text-[#afa7c3]">
                                <span>Communication</span>
                                <span class="text-[#a3a6ff]"><?php echo $candidate['communication_score']; ?>%</span>
                            </div>
                            <div class="h-1.5 w-full bg-[#1b1435] rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#6063ee] to-[#a3a6ff]" style="width: <?php echo $candidate['communication_score']; ?>%"></div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex justify-between text-xs font-bold uppercase text-[#afa7c3]">
                                <span>Teamwork</span>
                                <span class="text-[#a3a6ff]"><?php echo $candidate['teamwork_score']; ?>%</span>
                            </div>
                            <div class="h-1.5 w-full bg-[#1b1435] rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#6063ee] to-[#a3a6ff]" style="width: <?php echo $candidate['teamwork_score']; ?>%"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="glass-card rounded-3xl p-6 border-l-4 border-l-[#ff4d4d]">
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined text-[#ff4d4d]">warning</span>
                    <h3 class="font-bold text-white uppercase tracking-tight">Red Flag Warnings</h3>
                </div>

                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#ff4d4d] mt-1.5 shrink-0"></div>
                        <p class="text-sm text-[#afa7c3]">
                            Leaving risk predicted: <?php echo $candidate['leaving_risk']; ?>
                        </p>
                    </li>

                    <li class="flex items-start gap-3">
                        <div class="w-1.5 h-1.5 rounded-full bg-[#ff4d4d] mt-1.5 shrink-0"></div>
                        <p class="text-sm text-[#afa7c3]">
                            HR Notes: <?php echo $candidate['hr_notes']; ?>
                        </p>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-8 space-y-8">

    <div class="glass-card rounded-3xl p-8">
        <div class="flex-grow text-center md:text-left">
            <div class="flex flex-col md:flex-row md:items-center gap-4 mb-4">
                <h2 class="text-3xl font-black text-white">
                    <?php echo $candidate['name']; ?>
                </h2>

                <div class="flex gap-2 justify-center md:justify-start">
                    <span class="bg-[#1b1435] text-[#a3a6ff] text-[10px] font-bold px-3 py-1 rounded-full border border-[#a3a6ff]/20">
                        <?php echo strtoupper($candidate['role_applied']); ?>
                    </span>

                    <span class="bg-[#1b1435] text-[#a3a6ff] text-[10px] font-bold px-3 py-1 rounded-full border border-[#a3a6ff]/20">
                        <?php echo strtoupper($candidate['location']); ?>
                    </span>
                </div>
            </div>

           <div class="glass-card rounded-3xl p-8 mt-8">
    <h2 class="text-2xl font-bold text-white mb-6">
        Hindsight Memory Insights
    </h2>

    <div class="space-y-6">

        <div>
            <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                Similar Candidates
            </p>
            <p class="text-lg text-white">
                <?php echo $candidate['similar_candidates']; ?>
            </p>
        </div>

        <div>
            <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                Memory Summary
            </p>
            <p class="text-white leading-relaxed">
                <?php echo $candidate['hindsight_summary']; ?>
            </p>
        </div>

        <div>
            <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                Confidence Score
            </p>
            <p class="text-[#a3a6ff] text-2xl font-bold">
                <?php echo $candidate['confidence_score']; ?>%
            </p>
        </div>

        <div>
            <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                Final Reasoning
            </p>
            <p class="text-white leading-relaxed">
                <?php echo $candidate['final_reasoning']; ?>
            </p>
        </div>

    </div>
</div>
            <p class="text-[#afa7c3] leading-relaxed mb-6 max-w-2xl">
                Candidate has experience level: <?php echo $candidate['experience']; ?>.
                Education: <?php echo $candidate['education']; ?>.
                Core skills include: <?php echo $candidate['skills']; ?>.
            </p>

            <div class="flex gap-4 justify-center md:justify-start">
                <a class="text-[#6063ee] flex items-center gap-2 text-sm font-bold" href="#">
                    <span class="material-symbols-outlined text-base">link</span>
                    <?php echo $candidate['projects']; ?>
                </a>

                <a class="text-[#6063ee] flex items-center gap-2 text-sm font-bold" href="<?php echo $candidate['resume_file']; ?>" target="_blank">
                    <span class="material-symbols-outlined text-base">description</span>
                    Original Resume
                </a>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-3xl p-8">
        <h3 class="text-2xl font-bold mb-6 text-white">
            Hindsight Memory Insights
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-[#1b1435] rounded-2xl p-6 border border-[#2d2547]">
                <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                    Memory Summary
                </p>
                <p class="text-white leading-relaxed">
                    <?php echo $candidate['hindsight_summary']; ?>
                </p>
            </div>

            <div class="bg-[#1b1435] rounded-2xl p-6 border border-[#2d2547]">
                <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                    Similar Past Candidates
                </p>
                <p class="text-white leading-relaxed">
                    <?php echo $candidate['similar_candidates']; ?>
                </p>
            </div>

            <div class="bg-[#1b1435] rounded-2xl p-6 border border-[#2d2547]">
                <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                    Confidence Score
                </p>
                <p class="text-[#a3a6ff] text-4xl font-black">
                    <?php echo $candidate['confidence_score']; ?>%
                </p>
            </div>

            <div class="bg-[#1b1435] rounded-2xl p-6 border border-[#2d2547]">
                <p class="text-sm uppercase tracking-wider text-[#afa7c3] mb-2">
                    Final AI Reasoning
                </p>
                <p class="text-white leading-relaxed">
                    <?php echo $candidate['final_reasoning']; ?>
                </p>
            </div>

        </div>
    </div>

</div>