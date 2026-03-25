<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

$album_titles = [
    "Face the Sun",
    "FML",
    "Attacca",
    "Love&Letter",
    "SEVENTEENTH HEAVEN",
    "SECTOR17",
    "Al1",
    "Heng:garæ",
];

$album_images = [
    "fts.png",
    "fml.png",
    "attacca.png",
    "loveletter.png",
    "svth.png",
    "sector17.png",
    "al1.png",
    "heng.png",
];

$album_tracks = [9, 6, 7, 10, 8, 13, 7, 6];

$album_desc = [
    "Face the Sun is the fourth studio album by South Korean boy band SEVENTEEN, released on May 27, 2022, featuring nine tracks led by the title song 'Hot'. Described as their most personal project, the album represents a courageous step forward to confront their inner fears and shadows, aiming to become an influential force like the sun.",
    "FML is the 10th EP by SEVENTEEN, released on April 24, 2023, featuring double title tracks 'Fck My Life' and 'Super'. It serves as a message of hope and solidarity to youth, offering two interpretations of the title: 'Fck My Life' (experiencing hardships) and 'Fight for My Life' (fighting back).",
    "Attacca is the ninth mini-album by SEVENTEEN, released on October 22, 2021, featuring a loud, passionate, and rock-driven sound centered on the theme of love. The 23-minute, seven-track EP is part of their 'Power of 'Love'' project and marked a shift toward pop-punk, highlighted by the title track 'Rock with You'.",
    "Love & Letter is the first studio album by SEVENTEEN, released on April 25, 2016, focusing on themes of first love with a youthful, romantic, and energetic concept. Members largely wrote and composed all 10 tracks, including the title song 'Pretty U,' earning them their first music show wins.",
    "SEVENTEENTH HEAVEN is the 11th mini-album by SEVENTEEN, released on October 23, 2023, serving as an upbeat, celebratory 8-track EP representing the group's joy and success. Produced by Woozi and Bumzu, it features the title track 'God of Music' and a collaboration with Marshmello on the track 'SOS', blending refreshing sounds with a festival theme. ",
    "SECTOR 17 is the July 2022 repackage of SEVENTEEN's fourth studio album, Face the Sun, representing a 'new beginning' and the arrival at a 'new ideal world'. It adds four new songs to the original nine tracks—including title track '_WORLD'—and explores themes of growth, success, and gratitude toward Carats, featuring both high-tempo and emotional tracks.",
    "Al1 (pronounced 'alone') is the fourth mini album by SEVENTEEN, released on May 22, 2017, marking a pivotal, emotional shift toward electropop and EDM with the title track 'Don't Wanna Cry'. The EP focuses on themes of youth, sorrow, and loneliness, featuring 6-8 tracks including unit songs. ",
    "Heng:garæ (2020) is the seventh mini-album by SEVENTEEN, titled after the Korean word for tossing someone into the air in celebration. Representing a shift toward youth, freedom, and ambition, it is an upbeat, celebratory record exploring the journey of finding one's purpose.",
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HOMEPAGE</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="video-bg-wrapper">
        <video class="video-bg" src="mikudance.mp4" autoplay muted loop playsinline></video>
        <div class="video-overlay"></div>

        <!-- Navbar -->
        <nav class="navbar">
            <a href="index.php" class="navbar-brand">
                <img
                    class="navbar-logo"
                    src="svtlogo.jpg"
                    onerror="this.style.background='#ff4da6';this.src='';"
                    alt="Logo" />
                <span class="navbar-title">SEVENTEEN ALBUMS
                </span>
            </a>
            <div class="navbar-actions">
                <span style="color:#aaa;font-size:.9rem;margin-right:8px;">
                    Hi, <?= htmlspecialchars($_SESSION['registered_name'] ?? 'User') ?>
                </span>

                <a href="logout.php" class="btn-outline btn-logout">Logout</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="homepage-main">
            <h2> POPULAR ALBUM</h2>

            <div class="album-grid">
                <?php for ($i = 0; $i < count($album_titles); $i++): ?>
                    <div class="album-card">
                        <img
                            src="<?= htmlspecialchars($album_images[$i]) ?>"
                            alt="<?= htmlspecialchars($album_titles[$i]) ?>"
                            onerror="this.src='https://via.placeholder.com/300x220?text=No+Image';" />
                        <div class="album-card-body">
                            <h3><?= htmlspecialchars($album_titles[$i]) ?></h3>
                            <p><?= htmlspecialchars($album_desc[$i]) ?></p>
                        </div>
                        <div class="album-card-footer">
                            <span class="album-tracks">Tracks. <?= $album_tracks[$i] ?></span>
                            <a href="#" class="btn-watch">Play &#9654;</a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </main>

        <!-- Footer -->
        <footer>
            <div>Copyright &copy; 2026. All rights reserved.</div>
            <div>Designed with <span class="heart">&#9829;</span> | Computer Programming - D</div>
        </footer>
    </div>
</body>

</html>