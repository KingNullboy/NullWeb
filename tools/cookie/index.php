<!DOCTYPE HTML>
<html>
<head>
    <?php
        $title = "Cookie Cloud - NullTools";
        include $_SERVER['DOCUMENT_ROOT'] . '/includes/meta.php';
    ?>
    <script src="script.js" defer></script>

    <style>
        .cookie-container {
            max-width: 850px;
            width: 92%;
            margin: 40px auto;
        }

        .cookie-panel {
            border: 2px solid <?= $border ?>;
            background: <?= $bg ?>;
            color: <?= $text ?>;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .cookie-panel h2 {
            color: <?= $border ?>;
            margin-top: 0;
        }

        .cookie-input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            background: rgba(255,255,255,0.05);
            border: 1px solid <?= $border ?>;
            color: <?= $text ?>;
            border-radius: 8px;
            margin: 8px 0 15px;
        }

        .cookie-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cookie-actions button {
            flex: 1;
            min-width: 140px;
        }

        .cookie-muted {
            opacity: 0.65;
            font-size: 0.9rem;
        }

        #cookieMessage {
            margin: 15px 0;
            font-weight: bold;
            min-height: 1.2em;
        }

        #saveData {
            min-height: 160px;
            resize: vertical;
            font-family: monospace;
        }
    </style>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/navbar.php'; ?>

    <main class="cookie-container">
        <h1>Cookie Cloud</h1>
        <p class="cookie-muted">
            Cloud synchronization for Cookie Clicker.
        </p>

        <div id="cookieMessage" role="status" aria-live="polite"></div>

        <section class="cookie-panel">
            <h2>Account</h2>
            <p>
                Signed in as <strong id="cookieUsername">Loading...</strong>
            </p>
        </section>

        <section class="cookie-panel">
            <h2>Cloud Save</h2>

            <p>
                Status: <strong id="saveExists">Loading...</strong>
            </p>
            <p>
                Revision: <strong id="saveRevision">—</strong>
            </p>
            <p>
                Last updated: <strong id="saveUpdated">—</strong>
            </p>

            <hr>

            <label for="saveData">Cookie Clicker save data</label>
            <textarea
                id="saveData"
                class="cookie-input"
                placeholder="Paste a Cookie Clicker save here to upload it..."
            ></textarea>

            <div class="cookie-actions">
                <button type="button" class="headerbtn" id="uploadSave">
                    Upload Save
                </button>

                <button type="button" class="headerbtn" id="downloadSave">
                    Download Save
                </button>
            </div>

            <p class="cookie-muted">
                Uploading replaces your current cloud save.
                Revision conflicts are detected automatically.
            </p>
        </section>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>
</html>
