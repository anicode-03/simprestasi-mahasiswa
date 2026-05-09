{{-- resources/views/pdf-viewer.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>PDF Viewer</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #525659; }
        #pdf-container { display: flex; flex-direction: column; align-items: center; padding: 20px; }
        .pdf-page { margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .pdf-page canvas { display: block; }
        #controls { position: fixed; top: 20px; right: 20px; z-index: 1000; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; background: #1e3a8a; color: white; border: none; border-radius: 8px; cursor: pointer; font-family: sans-serif; font-size: 14px; }
        .btn:hover { background: #172e6e; }
    </style>
</head>
<body>
    <div id="controls">
        <button class="btn" onclick="window.history.back()">← Kembali</button>
        <button class="btn" onclick="window.open(pdfUrl, '_blank')">Download</button>
    </div>
    <div id="pdf-container"></div>

    <script>
        const pdfUrl = '{{ $url }}'; // URL PDF
        const pdfTitle = '{{ $title }}';
        
        document.title = pdfTitle;

        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdf) {
            for (let i = 1; i <= pdf.numPages; i++) {
                pdf.getPage(i).then(function(page) {
                    const scale = 1.5;
                    const viewport = page.getViewport({ scale: scale });
                    
                    const pageDiv = document.createElement('div');
                    pageDiv.className = 'pdf-page';
                    
                    const canvas = document.createElement('canvas');
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    
                    pageDiv.appendChild(canvas);
                    document.getElementById('pdf-container').appendChild(pageDiv);
                    
                    const context = canvas.getContext('2d');
                    page.render({
                        canvasContext: context,
                        viewport: viewport
                    });
                });
            }
        });
    </script>
</body>
</html>