@extends('layouts.app')

@section('page_title', 'Edit Survey')
@section('breadcrumb', 'Surveys / Edit')

@section('content')

<h1 class="page-title">Edit Survey</h1>
<p class="page-subtitle">Editing: {{ $survey->title }}</p>

<div class="builder-grid">

    <div class="builder-main">

        <div class="builder-card">
            <h3>Survey Information</h3>
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" class="form-input" id="surveyTitle" value="{{ $survey->title }}">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-textarea" id="surveyDesc">{{ $survey->description }}</textarea>
            </div>
        </div>

        <div class="builder-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="margin-bottom:0">Questions</h3>
                <span id="qCount" style="font-size:13px;color:var(--text-3);font-weight:600">0 questions</span>
            </div>
            <div class="question-list" id="questionList"></div>
            <button class="btn-add-question" id="addQuestionBtn">
                <i class="fas fa-plus"></i> Add Question
            </button>
        </div>

    </div>

    <div class="builder-side">

        <div class="builder-card">
            <h3>Settings</h3>
            <div class="form-group">
                <label class="form-label">Start Date</label>
                <input class="form-input" id="surveyStart" type="date" value="{{ $survey->start_date?->format('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label class="form-label">End Date</label>
                <input class="form-input" id="surveyEnd" type="date" value="{{ $survey->end_date?->format('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Max Responses</label>
                <input class="form-input" id="surveyTarget" type="number" value="{{ $survey->max_responses }}">
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-select" id="surveyStatus">
                    @foreach(['draft','scheduled','active','closed'] as $s)
                        <option value="{{ $s }}" {{ $survey->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <select class="form-select" id="surveyCategory">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $survey->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="builder-card">
            <h3>Save Changes</h3>
            <div style="display:flex;flex-direction:column;gap:8px">
                <button class="btn-primary" style="width:100%;justify-content:center" onclick="updateSurvey()">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('admin.surveys.index') }}" class="btn-outline" style="width:100%;justify-content:center">
                    Cancel
                </a>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
// Load existing questions from PHP
let builderQuestions = @json($questions);
let nextQId = builderQuestions.length + 1;

// Normalize types from DB (underscores) to JS (hyphens)
builderQuestions = builderQuestions.map(q => ({
    id: q.id,
    type: q.type.replace(/_/g, '-'),
    text: q.question_text,
    required: q.is_required,
    options: q.options ? q.options.map(o => o.option_text) : []
}));

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('addQuestionBtn').addEventListener('click', addQuestion);
    renderBuilder();
});

function addQuestion() {
    builderQuestions.push({ id: nextQId++, type: 'single-choice', text: '', required: false, options: ['Option 1', 'Option 2'] });
    renderBuilder();
}

function renderBuilder() {
    document.getElementById('qCount').textContent = builderQuestions.length + ' question' + (builderQuestions.length !== 1 ? 's' : '');
    document.getElementById('questionList').innerHTML = builderQuestions.map((q, i) => buildQuestionCard(q, i)).join('');
}

function buildQuestionCard(q, i) {
    const showOptions = ['single-choice', 'multi-choice', 'likert'].includes(q.type);
    const optionsHtml = showOptions ? `
        <div class="q-options">
            ${q.options.map((opt, oi) => `
                <div class="q-option-row">
                    <span class="q-option-dot"></span>
                    <input type="text" value="${escHtml(opt)}" oninput="updateOption(${i},${oi},this.value)" style="font-size:14px">
                    <button class="q-remove-opt" onclick="removeOption(${i},${oi})"><i class="fas fa-xmark"></i></button>
                </div>`).join('')}
            <button class="q-add-opt" onclick="addOption(${i})"><i class="fas fa-plus"></i> Add Option</button>
        </div>` : '';

    return `
    <div class="question-card">
        <div class="question-card-header">
            <span class="q-num">Q${i + 1}</span>
            <select class="q-type-select" onchange="changeType(${i},this.value)">
                <option value="single-choice" ${q.type==='single-choice'?'selected':''}>Multiple Choice</option>
                <option value="multi-choice" ${q.type==='multi-choice'?'selected':''}>Checkboxes</option>
                <option value="rating" ${q.type==='rating'?'selected':''}>Star Rating</option>
                <option value="nps" ${q.type==='nps'?'selected':''}>NPS (0-10)</option>
                <option value="text-short" ${q.type==='text-short'?'selected':''}>Short Text</option>
                <option value="text-long" ${q.type==='text-long'?'selected':''}>Long Text</option>
                <option value="likert" ${q.type==='likert'?'selected':''}>Likert Scale</option>
            </select>
            <label class="q-required-toggle" onclick="toggleRequired(${i})">
                <span>Required</span>
                <div class="q-toggle-track ${q.required?'on':''}"><div class="q-toggle-thumb"></div></div>
            </label>
        </div>
        <input class="q-text-input" placeholder="Enter your question..." value="${escHtml(q.text)}" oninput="updateText(${i},this.value)">
        ${optionsHtml}
        <div class="question-card-footer">
            ${i > 0 ? `<button class="q-action-btn" onclick="moveQ(${i},-1)"><i class="fas fa-arrow-up"></i></button>` : ''}
            ${i < builderQuestions.length-1 ? `<button class="q-action-btn" onclick="moveQ(${i},1)"><i class="fas fa-arrow-down"></i></button>` : ''}
            <button class="q-action-btn del" onclick="removeQ(${i})"><i class="fas fa-trash-alt"></i></button>
        </div>
    </div>`;
}

function changeType(i,type){builderQuestions[i].type=type;if(['single-choice','multi-choice','likert'].includes(type)&&!builderQuestions[i].options.length){builderQuestions[i].options=['Option 1','Option 2'];}else if(!['single-choice','multi-choice','likert'].includes(type)){builderQuestions[i].options=[];}renderBuilder();}
function toggleRequired(i){builderQuestions[i].required=!builderQuestions[i].required;renderBuilder();}
function updateText(i,val){builderQuestions[i].text=val;}
function updateOption(qi,oi,val){builderQuestions[qi].options[oi]=val;}
function addOption(i){builderQuestions[i].options.push('Option '+(builderQuestions[i].options.length+1));renderBuilder();}
function removeOption(qi,oi){if(builderQuestions[qi].options.length>1){builderQuestions[qi].options.splice(oi,1);renderBuilder();}}
function moveQ(i,dir){let t=builderQuestions[i];builderQuestions[i]=builderQuestions[i+dir];builderQuestions[i+dir]=t;renderBuilder();}
function removeQ(i){builderQuestions.splice(i,1);renderBuilder();}
function escHtml(s){return String(s).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}

function updateSurvey() {
    const title = document.getElementById('surveyTitle').value.trim();
    if (!title) return showToast('Title is required', 'error');
    if (!builderQuestions.length) return showToast('Add at least one question', 'error');
    if (builderQuestions.some(q => !q.text.trim())) return showToast('All questions need text', 'error');

    const payload = {
        title,
        description: document.getElementById('surveyDesc').value,
        start_date: document.getElementById('surveyStart').value || null,
        end_date: document.getElementById('surveyEnd').value || null,
        max_responses: document.getElementById('surveyTarget').value || null,
        category_id: document.getElementById('surveyCategory').value || null,
        status: document.getElementById('surveyStatus').value,
        structure: builderQuestions,
        _method: 'PUT'
    };

    fetch('{{ route("admin.surveys.update", $survey) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Survey updated!', 'success');
            setTimeout(() => window.location.href = '{{ route("admin.surveys.index") }}', 800);
        } else {
            showToast(data.error || 'Failed to update', 'error');
        }
    })
    .catch(() => showToast('Server error', 'error'));
}
</script>
@endpush