<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interactive Handbook</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/3/turn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    
    <style>
        body { 
            background-color: #1a1a1a; 
            margin: 0; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            font-family: sans-serif; 
            color: white; 
            overflow: hidden; 
        }

        /* Essential: The container must match the book size */
        #book-wrapper {
            position: relative;
            width: 900px;
            height: 600px;
            perspective: 1000px;
        }

        #handbook {
            width: 900px;
            height: 600px;
            display: none; /* Hide until PDF is rendered */
        }

        /* Each sheet of paper */
        .page {
            width: 450px;
            height: 600px;
            background-color: white;
            overflow: hidden;
        }

        canvas {
            display: block;
            width: 100%;
            height: 100%;
        }

        #controls { margin-top: 30px; z-index: 100; }
        
        button {
            padding: 8px 20px;
            background: #444;
            color: white;
            border: 1px solid #666;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover { background: #555; }

        #loading-info {
            position: absolute;
            font-size: 1.2rem;
            color: #ffcc00;
        }
    </style>
</head>
<body>

    <?php
    // Server-side check
    $pdf_path = FCPATH . 'uploads/handbook/2017-Revised-Students-Handbook-of-EVSU.pdf';
    if (!file_exists($pdf_path)) {
        echo "<h1 style='color:red;'>File Error: PDF not found at $pdf_path</h1>";
        exit;
    }
    ?>

    <div id="loading-info">Rendering Handbook... Please wait.</div>

    <div id="book-wrapper">
        <div id="handbook">
            </div>
    </div>

    <div id="controls">
        <button id="prev-btn">Previous</button>
        <span id="page-label">Page 1</span>
        <button id="next-btn">Next</button>
    </div>

    <script>
        const pdfUrl = '<?php echo base_url("uploads/handbook/2017-Revised-Students-Handbook-of-EVSU.pdf"); ?>';
        const pdfjsLib = window['pdfjs-dist/build/pdf'];
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';

        async function loadAndRender() {
            try {
                const loadingTask = pdfjsLib.getDocument(pdfUrl);
                const pdf = await loadingTask.promise;
                const book = $('#handbook');

                // 1. Create Divs for every page first
                for (let i = 1; i <= pdf.numPages; i++) {
                    book.append(`<div class="page"><canvas id="canvas-p${i}"></canvas></div>`);
                }

                // 2. Render PDF pages into canvases
                for (let i = 1; i <= pdf.numPages; i++) {
                    const page = await pdf.getPage(i);
                    const canvas = document.getElementById(`canvas-p${i}`);
                    const context = canvas.getContext('2d');

                    // Set high-res scale (2x) for clear text
                    const viewport = page.getViewport({ scale: 2 });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;

                    await page.render({
                        canvasContext: context,
                        viewport: viewport
                    }).promise;
                }

                // 3. Initialize Turn.js
                // We check if the function exists to avoid "undefined function 32"
                if ($.isFunction(book.turn)) {
                    $('#loading-info').hide();
                    book.show().turn({
                        width: 900,
                        height: 600,
                        autoCenter: true,
                        display: 'double',
                        acceleration: true,
                        gradients: true,
                        elevation: 50,
                        when: {
                            turned: function(e, page) {
                                $('#page-label').text(`Page ${page} of ${pdf.numPages}`);
                            }
                        }
                    });
                } else {
                    throw new Error("Turn.js library not loaded properly.");
                }

                // Attach Buttons
                $('#prev-btn').click(() => book.turn('previous'));
                $('#next-btn').click(() => book.turn('next'));

                // Keyboard support
                $(window).bind('keydown', function(e) {
                    if (e.keyCode === 37) book.turn('previous');
                    else if (e.keyCode === 39) book.turn('next');
                });

            } catch (err) {
                console.error(err);
                $('#loading-info').text("Error: " + err.message).css("color", "red");
            }
        }

        // Start the process
        $(document).ready(function() {
            loadAndRender();
        });
    </script>
</body>
</html>