<!DOCTYPE HTML>
<html>
	<head>
		<?php $title = "KingNullboy's 2026 Christmas List - NullWiki"; include $_SERVER['DOCUMENT_ROOT']."/includes/meta.php"; ?>
		<style>
			.wish-grid button {
				display: block;
				margin: 6px 0;
			}
		</style>
		<script>
			function rd(link) {
				window.location.href = link;
			}
		</script>
	</head>

	<body>
		<?php $navbarLogoRelPath = "../"; include $_SERVER['DOCUMENT_ROOT']."/includes/navbar.php"; ?>

		<main class="main-wrapper">
			<div class="wiki-container">

				<h1>KingNullboy's Christmas/Birthday List</h1>

				<p>
					A highly optimized collection of desired items, mostly games and hardware,
					organized in no particular financial reality.
				</p>

				<div class="wish-grid">

					<button onclick="rd('https://www.amazon.com/hz/wishlist/ls/23B1TEM8Y4V4J')">
						My Amazon Wishlist
					</button>

					<button onclick="rd('https://store.steampowered.com/sub/736589/')">
						Cuphead & The Delicious Last Course
					</button>

					<button onclick="rd('https://store.steampowered.com/app/4000/Garrys_Mod/')">
						Garry's Mod
					</button>

					<button onclick="rd('https://store.steampowered.com/app/361420/ASTRONEER/')">
						ASTRONEER
					</button>

					<button onclick="rd('https://store.steampowered.com/bundle/45751/Planet_Crafter_The_Galactic_Terraformer_Edition/')">
						Planet Crafter
					</button>

					<button onclick="rd('https://store.steampowered.com/app/367520/Hollow_Knight/')">
						Hollow Knight
					</button>

					<button onclick="rd('https://store.steampowered.com/app/504230/Celeste/')">
						Celeste
					</button>
					<button onclick="rd('https://store.steampowered.com/app/1245620/ELDEN_RING/')">
						Elden Ring
					</button>
                    <button onclick="rd('https://store.steampowered.com/app/374320/DARK_SOULS_III/')">
                        Dark Souls 3
                    </button>
                    <button onclick="rd('https://www.fangamer.com/collections/cookie-clicker/products/cookie-clicker-clicker-cookie-keychain')">
                        Cookie Clicker Clicker Cookie
                    </button>
					<button onclick="rd('https://store.steampowered.com/app/977950/A_Dance_of_Fire_and_Ice/')">
						A Dance of Fire and Ice
					</button>
					<button onclick="rd('https://store.steampowered.com/app/1240210/There_Is_No_Game_Wrong_Dimension/?snr=1_4_4__2401')">
						There is No Game: Wrong Dimension
					</button>
					<button onclick="rd('https://store.steampowered.com/app/1089980/The_Henry_Stickmin_Collection/?snr=1_4_4__2401')">
						The Henry Stickmin Collection
					</button>
				</div>
			</div>
		</main>

		<?php include "../../includes/footer.php"; ?>
	</body>
</html>
