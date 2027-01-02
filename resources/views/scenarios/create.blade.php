@extends('layouts.app')

@section('title', 'صمّم سيناريو الإعمار - توأم غزة الرقمي')

@push('styles')
<style>
    .stats-bar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px; }
    .stat-box { background: #fff; padding: 18px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #10b981; }
    .stat-box h4 { font-size: 13px; color: #64748b; margin-bottom: 5px; }
    .stat-box .val { font-size: 22px; font-weight: 800; color: #0f172a; }
    .alerts-container { margin-bottom: 20px; }
    .smart-alert { padding: 12px 18px; border-radius: 10px; margin-bottom: 8px; font-weight: 700; font-size: 14px; }
    .alert-warn { background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; }
    .alert-err { background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; }
    .alert-ok { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
    .builder-layout { display: grid; grid-template-columns: 300px 1fr; gap: 25px; align-items: start; }
    .facilities-panel, .grid-panel { background: #fff; padding: 20px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .facility-item { background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 12px; margin-bottom: 12px; cursor: grab; display: flex; align-items: center; gap: 12px; }
    .facility-item:hover { border-color: #10b981; background: #ecfdf5; }
    .facility-icon { font-size: 28px; }
    .grid-board { display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px; background: #e2e8f0; padding: 12px; border-radius: 14px; margin-bottom: 20px; }
    .grid-cell { aspect-ratio: 1 / 1; background: #f8fafc; border-radius: 10px; border: 2px solid #cbd5e1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; position: relative; }
    .grid-cell.drag-over { background: #d1fae5; border-color: #10b981; }
    .grid-cell.occupied { background: #fff; border-color: #0284c7; }
    .remove-btn { position: absolute; top: 3px; left: 3px; background: #ef4444; color: #fff; border: none; border-radius: 50%; width: 18px; height: 18px; font-size: 11px; cursor: pointer; display: none; }
    .grid-cell.occupied:hover .remove-btn { display: block; }
    .save-box { background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; }
    .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 5px; margin-bottom: 15px; }
</style>
@endpush

@section('content')
<div class="container">
    <h2 style="margin-bottom: 20px; font-weight: 800;">🏗️ غرفة التخطيط التفاعلية (2D Scenario Builder)</h2>

    <div class="stats-bar">
        <div class="stat-box"><h4>💰 التكلفة الكلية (الحد 5 مليون $)</h4><div class="val" id="stat-cost">$0</div></div>
        <div class="stat-box"><h4>⏳ المدة التقديرية</h4><div class="val" id="stat-duration">0 شهر</div></div>
        <div class="stat-box"><h4>👥 عدد المستفيدين</h4><div class="val" id="stat-beneficiaries">0 نسمة</div></div>
        <div class="stat-box"><h4>🌳 نسبة المساحات الخضراء</h4><div class="val" id="stat-green">0%</div></div>
    </div>

    <div class="alerts-container" id="alerts-box"></div>
    @if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #fecaca;">
        <ul style="margin: 0; padding-right: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="builder-layout">
        <div class="facilities-panel">
            <h3 style="margin-bottom: 15px; font-size: 18px;">اسحب المرافق إلى الشبكة:</h3>
            @foreach($facilities as $facility)
            <div class="facility-item" draggable="true"
                 data-id="{{ $facility->id }}" data-name="{{ $facility->name }}"
                 data-type="{{ $facility->type }}" data-icon="{{ $facility->icon ?? '🏢' }}"
                 data-cost="{{ $facility->cost }}" data-duration="{{ $facility->duration_months }}"
                 data-capacity="{{ $facility->capacity }}">
                <div class="facility-icon">{{ $facility->icon ?? '🏢' }}</div>
                <div>
                    <strong style="display:block;">{{ $facility->name }}</strong>
                    <span style="font-size:12px; color:#64748b;">${{ number_format($facility->cost) }} | {{ $facility->duration_months }} شهر</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="grid-panel">
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <strong>مخطط الحي (36 خلية - 6×6)</strong>
                <button type="button" onclick="clearGrid()" style="background:#ef4444; color:#fff; border:none; padding:5px 12px; border-radius:6px; cursor:pointer;">تفريغ الشبكة</button>
            </div>

            <div class="grid-board">
                @for($r = 0; $r < 6; $r++)
                    @for($c = 0; $c < 6; $c++)
                        <div class="grid-cell" data-row="{{ $r }}" data-col="{{ $c }}">
                            <button type="button" class="remove-btn" onclick="removeCell({{ $r }}, {{ $c }})">×</button>
                            <div class="cell-content"></div>
                        </div>
                    @endfor
                @endfor
            </div>

            <form action="{{ route('scenarios.store') }}" method="POST" class="save-box" id="scenario-form">
                @csrf
                <input type="hidden" name="total_cost" id="input-cost" value="0">
                <input type="hidden" name="total_duration" id="input-duration" value="0">
                <input type="hidden" name="total_beneficiaries" id="input-beneficiaries" value="0">
                <input type="hidden" name="green_percentage" id="input-green" value="0">
                <input type="hidden" name="cells_data" id="input-cells" value="[]">

                <label><strong>عنوان السيناريو المقترح *</strong></label>
                <input type="text" name="title" class="form-control" placeholder="مثلاً: مخطط حي الشجاعية" required>

                <label><strong>وصف مختصر</strong></label>
                <textarea name="description" rows="2" class="form-control"></textarea>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:14px;">💾 حفظ ونشر السيناريو</button>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    const MAX_BUDGET = 5000000;
    const TOTAL_CELLS = 36;
    let draggedFacility = null;
    let gridState = {};

    document.querySelectorAll('.facility-item').forEach(item => {
        item.addEventListener('dragstart', function() {
            draggedFacility = {
                id: this.dataset.id, name: this.dataset.name, type: this.dataset.type,
                icon: this.dataset.icon, cost: parseFloat(this.dataset.cost),
                duration: parseInt(this.dataset.duration), capacity: parseInt(this.dataset.capacity)
            };
        });
    });

    document.querySelectorAll('.grid-cell').forEach(cell => {
        cell.addEventListener('dragover', e => { e.preventDefault(); cell.classList.add('drag-over'); });
        cell.addEventListener('dragleave', () => cell.classList.remove('drag-over'));
        cell.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            if (!draggedFacility) return;

            const r = parseInt(this.dataset.row);
            const c = parseInt(this.dataset.col);
            const key = r + '-' + c;

            let currentCost = calculateTotals().cost;
            if (gridState[key]) currentCost -= gridState[key].cost;
            if (currentCost + draggedFacility.cost > MAX_BUDGET) {
                showInstantError("🚫 قيد مالي: التكلفة ستتجاوز 5 مليون دولار!");
                return;
            }

            if (hasConflictNeighbor(r, c, draggedFacility.type)) {
                showInstantError("🚫 قيد هندسي: لا يمكن وضع مدرسة بجانب مكب نفايات!");
                return;
            }

            gridState[key] = { ...draggedFacility, row: r, col: c };
            this.classList.add('occupied');
            this.querySelector('.cell-content').innerHTML = `<div style="font-size:24px">${draggedFacility.icon}</div><div style="font-size:11px;font-weight:bold">${draggedFacility.name}</div>`;
            updateDashboard();
        });
    });

    function hasConflictNeighbor(r, c, newType) {
        if (newType !== 'education' && newType !== 'waste') return false;
        const conflict = (newType === 'education') ? 'waste' : 'education';
        const neighbors = [(r-1)+'-'+c, (r+1)+'-'+c, r+'-'+(c-1), r+'-'+(c+1)];
        return neighbors.some(k => gridState[k] && gridState[k].type === conflict);
    }

    function removeCell(r, c) {
        delete gridState[r + '-' + c];
        const cell = document.querySelector(`.grid-cell[data-row="${r}"][data-col="${c}"]`);
        cell.classList.remove('occupied');
        cell.querySelector('.cell-content').innerHTML = '';
        updateDashboard();
    }

    function clearGrid() {
        gridState = {};
        document.querySelectorAll('.grid-cell').forEach(c => { c.classList.remove('occupied'); c.querySelector('.cell-content').innerHTML = ''; });
        updateDashboard();
    }

    function calculateTotals() {
        let cost = 0, duration = 0, beneficiaries = 0, greenCount = 0, hasHealth = false;
        Object.values(gridState).forEach(item => {
            cost += item.cost; duration += item.duration; beneficiaries += item.capacity;
            if (item.type === 'green') greenCount++;
            if (item.type === 'health') hasHealth = true;
        });
        return { cost, duration, beneficiaries, greenPercent: ((greenCount / TOTAL_CELLS) * 100).toFixed(1), hasHealth };
    }

    function updateDashboard() {
        const s = calculateTotals();
        document.getElementById('stat-cost').innerText = '$' + s.cost.toLocaleString();
        document.getElementById('stat-duration').innerText = s.duration + ' شهر';
        document.getElementById('stat-beneficiaries').innerText = s.beneficiaries.toLocaleString() + ' نسمة';
        document.getElementById('stat-green').innerText = s.greenPercent + '%';

        document.getElementById('input-cost').value = s.cost;
        document.getElementById('input-duration').value = s.duration;
        document.getElementById('input-beneficiaries').value = s.beneficiaries;
        document.getElementById('input-green').value = s.greenPercent;
        document.getElementById('input-cells').value = JSON.stringify(Object.values(gridState));

        const box = document.getElementById('alerts-box');
        box.innerHTML = '';
        if (Object.keys(gridState).length > 0) {
            if (!s.hasHealth) box.innerHTML += '<div class="smart-alert alert-warn">⚠️ تنبيه: لا توجد عيادة طبية في الحي.</div>';
            if (parseFloat(s.greenPercent) < 10) box.innerHTML += '<div class="smart-alert alert-warn">⚠️ تنبيه: نسبة المساحات الخضراء أقل من 10%.</div>';
            if (s.hasHealth && parseFloat(s.greenPercent) >= 10) box.innerHTML += '<div class="smart-alert alert-ok">✅ مخطط متوازن وممتاز!</div>';
        }
    }

    function showInstantError(msg) {
        document.getElementById('alerts-box').innerHTML = `<div class="smart-alert alert-err">${msg}</div>` + document.getElementById('alerts-box').innerHTML;
    }
</script>
@endpush
