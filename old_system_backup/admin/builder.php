<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
secure_session_start();
require_admin_login();

$sections = get_sections_ordered($pdo);
$products = $pdo->query("SELECT id, name, price FROM products WHERE is_active = 1")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Visual Builder - Admin</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <style>
        :root { --sidebar-w: 320px; --top-h: 60px; }
        body, html { height: 100%; margin: 0; overflow: hidden; font-family: 'Inter', sans-serif; }
        
        .builder-top { 
            height: var(--top-h); 
            background: #1f2937; 
            color: #fff; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 0 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        
        .builder-main { display: flex; height: calc(100vh - var(--top-h)); }
        
        /* Widget Sidebar */
        .widget-sidebar { 
            width: var(--sidebar-w); 
            background: #fff; 
            border-right: 1px solid #e5e7eb; 
            display: flex; 
            flex-direction: column; 
            z-index: 100;
        }
        .widget-tabs { display: flex; border-bottom: 1px solid #e5e7eb; }
        .widget-tabs button { flex: 1; padding: 15px; border: none; background: none; cursor: pointer; font-weight: 600; color: #6b7280; }
        .widget-tabs button.active { color: #4e73df; border-bottom: 2px solid #4e73df; }
        
        .widget-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; padding: 20px; overflow-y: auto; }
        .widget-item { 
            background: #f9fafb; 
            border: 1px solid #e5e7eb; 
            padding: 15px; 
            text-align: center; 
            border-radius: 8px; 
            cursor: grab; 
            transition: 0.2s;
            user-select: none;
        }
        .widget-item:hover { border-color: #4e73df; color: #4e73df; background: #eff6ff; }
        .widget-item i { display: block; font-size: 1.5rem; margin-bottom: 8px; }
        .widget-item span { font-size: 0.8rem; font-weight: 500; }
        
        /* Structure/Navigator */
        .structure-list { padding: 20px; overflow-y: auto; display: none; }
        .structure-item { 
            padding: 8px 12px; 
            background: #f3f4f6; 
            margin-bottom: 5px; 
            border-radius: 4px; 
            font-size: 0.85rem; 
            display: flex; 
            justify-content: space-between;
        }

        /* Preview Area */
        .preview-container { flex: 1; background: #374151; padding: 30px; overflow: hidden; position: relative; }
        .preview-inner { 
            width: 100%; height: 100%; background: #fff; border-radius: 5px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); overflow: hidden;
            display: flex; flex-direction: column;
        }
        iframe { flex: 1; border: none; }
        
        .publish-btn { background: #10b981; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.2s; }
        .publish-btn:hover { background: #059669; }
        .exit-btn { color: #9ca3af; text-decoration: none; font-size: 1.2rem; }
        
        /* Loading */
        #loader { 
            position: absolute; top:0; left:0; width:100%; height:100%; 
            background: rgba(255,255,255,0.8); display: none; 
            justify-content: center; align-items: center; z-index: 2000; 
        }
    </style>
</head>
<body>

<div class="builder-top">
    <div>
        <a href="index.php" class="exit-btn"><i class="fas fa-times"></i></a>
        <span style="margin-left: 20px; font-weight: bold;">Visual Builder v2.0</span>
    </div>
    <div style="display: flex; gap: 15px; align-items: center;">
        <span id="save-status" style="font-size: 0.8rem; color: #9ca3af;">Draft Autosaved</span>
        <button class="publish-btn" id="publish-btn"><i class="fas fa-paper-plane"></i> Publish</button>
    </div>
</div>

<div class="builder-main">
    <div class="widget-sidebar">
        <div class="widget-tabs">
            <button class="active" onclick="showTab('widgets')">Widgets</button>
            <button onclick="showTab('structure')">Layout</button>
        </div>
        
        <div id="tab-widgets" class="widget-grid">
            <div class="widget-item" data-type="row" data-cols="1">
                <i class="fas fa-columns"></i><span>1 Column Row</span>
            </div>
            <div class="widget-item" data-type="row" data-cols="2">
                <i class="fas fa-columns"></i><span>2 Columns Row</span>
            </div>
            <div class="widget-item" data-type="text" data-tag="h1">
                <i class="fas fa-heading"></i><span>Heading 1</span>
            </div>
            <div class="widget-item" data-type="text" data-tag="p">
                <i class="fas fa-paragraph"></i><span>Paragraph</span>
            </div>
            <div class="widget-item" data-type="button">
                <i class="fas fa-rectangle-ad"></i><span>Button</span>
            </div>
            <div class="widget-item" data-type="image">
                <i class="fas fa-image"></i><span>Image</span>
            </div>
            <div class="widget-item" data-type="products">
                <i class="fas fa-shopping-basket"></i><span>Product Grid</span>
            </div>
        </div>

        <div id="tab-structure" class="structure-list" id="navigator">
            <!-- Dynamic structure list -->
        </div>
    </div>

    <div class="preview-container">
        <div id="loader"><i class="fas fa-circle-notch fa-spin fa-3x" style="color: #4e73df;"></i></div>
        <div class="preview-inner">
            <iframe src="../index.php?preview=true" id="preview-iframe"></iframe>
        </div>
    </div>
</div>

<script>
    const iframe = document.getElementById('preview-iframe');
    const loader = document.getElementById('loader');
    const publishBtn = document.getElementById('publish-btn');
    
    // Core Layout State (Initial from DB would go here)
    let layoutState = <?php 
        $all_ordered = get_sections_ordered($pdo);
        $full_layout = [];
        foreach($all_ordered as $s) {
            $json = json_decode($s['layout_json'], true);
            if($json) $full_layout = array_merge($full_layout, $json);
        }
        echo json_encode($full_layout); 
    ?>;

    function showTab(tab) {
        document.querySelectorAll('.widget-tabs button').forEach(b => b.classList.remove('active'));
        document.querySelector(`.widget-tabs button[onclick="showTab('${tab}')"]`).classList.add('active');
        document.getElementById('tab-widgets').style.display = tab === 'widgets' ? 'grid' : 'none';
        document.getElementById('tab-structure').style.display = tab === 'structure' ? 'block' : 'none';
    }

    // Refresh Preview
    function refreshPreview() {
        loader.style.display = 'flex';
        // We'll send the state via POST or temp Session to index.php for preview
        // For now, let's use a simple approach: update a temporary layout file or param
        fetch('api_save_builder.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'preview_state', state: layoutState })
        }).then(() => {
            iframe.contentWindow.location.reload();
        }).finally(() => {
            setTimeout(() => loader.style.display = 'none', 500);
        });
    }

    // Initialize Sidebar Widgets as Draggable
    Sortable.create(document.getElementById('tab-widgets'), {
        group: { name: 'widgets', pull: 'clone', put: false },
        sort: false,
        animation: 150
    });

    // Structure Navigator Logic
    const navigatorEl = document.getElementById('tab-structure');
    
    function renderNavigator() {
        navigatorEl.innerHTML = '';
        layoutState.forEach((row, rIdx) => {
            const rowDiv = document.createElement('div');
            rowDiv.className = 'structure-item';
            rowDiv.innerHTML = `<span><i class="fas fa-grip-vertical"></i> Row ${rIdx + 1}</span> 
                <div>
                    <i class="fas fa-trash trash-btn" onclick="deleteRow(${rIdx})"></i>
                </div>`;
            navigatorEl.appendChild(rowDiv);
            
            row.columns.forEach((col, cIdx) => {
                const colDiv = document.createElement('div');
                colDiv.style.marginLeft = '20px';
                colDiv.className = 'structure-item';
                colDiv.innerHTML = `<span>Column ${cIdx + 1} (${col.width}Cols)</span>`;
                navigatorEl.appendChild(colDiv);
                
                col.widgets.forEach((w, wIdx) => {
                    const wDiv = document.createElement('div');
                    wDiv.style.marginLeft = '40px';
                    wDiv.className = 'structure-item';
                    wDiv.innerHTML = `<span>${w.type.toUpperCase()}</span>`;
                    navigatorEl.appendChild(wDiv);
                });
            });
        });

        // Initialize Sortable on navigator for reordering rows
        Sortable.create(navigatorEl, {
            animation: 150,
            onEnd: (evt) => {
                const item = layoutState.splice(evt.oldIndex, 1)[0];
                layoutState.splice(evt.newIndex, 0, item);
                refreshPreview();
            }
        });
    }

    // Add Widget to state
    document.querySelectorAll('.widget-item').forEach(item => {
        item.addEventListener('click', () => {
            const data = item.dataset;
            if(data.type === 'row') {
                const cols = parseInt(data.cols);
                const columns = [];
                for(let i=0; i<cols; i++) columns.push({ width: 12/cols, widgets: [] });
                layoutState.push({ type: 'row', columns: columns });
            } else {
                // Add to last row, first column for now
                if(layoutState.length === 0) {
                    layoutState.push({ type: 'row', columns: [{ width: 12, widgets: [] }] });
                }
                layoutState[layoutState.length - 1].columns[0].widgets.push({
                    type: data.type,
                    tag: data.tag || 'div',
                    content: 'New ' + data.type,
                    field: 'content_' + Date.now()
                });
            }
            renderNavigator();
            refreshPreview();
        });
    });

    function deleteRow(idx) {
        if(confirm('Delete this row?')) {
            layoutState.splice(idx, 1);
            renderNavigator();
            refreshPreview();
        }
    }

    publishBtn.addEventListener('click', async () => {
        publishBtn.disabled = true;
        publishBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publishing...';
        
        try {
            const res = await fetch('api_save_builder.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'publish_v2', state: layoutState })
            }).then(r => r.json());

            if(res.success) {
                alert('Published Successfully! All changes are now live.');
            } else {
                alert('Error: ' + res.message);
            }
        } catch (e) {
            alert('Error publishing changes.');
        } finally {
            publishBtn.disabled = false;
            publishBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Publish';
        }
    });

    // Initial render
    renderNavigator();
    refreshPreview();
</script>

</body>
</html>
