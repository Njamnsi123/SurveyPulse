/* ═══════════════════════════════════════════════════════
   SurveyPulse — User Survey JS
   Handles: survey list, taking, submission, completion
   ═══════════════════════════════════════════════════════ */

'use strict';

/* ─── STATE ─── */
var currentFilter   = 'all';
var currentSurvey   = null;
var currentQIndex   = 0;
var answers         = {};
var isReview        = false;
var startTime       = null;
var slideDirection  = 1;

/* ═══════════════════════════════════════
   SURVEY LIST
   ═══════════════════════════════════════ */

function initSurveyList() {
    setGreeting();
    renderStats();
    renderFilters();
    renderSurveys();
}

function setGreeting() {
    var h = new Date().getHours();
    var g = h < 12 ? 'Good morning' : h < 17 ? 'Good afternoon' : 'Good evening';
    var name = window.APP ? window.APP.user.name : '';
    var el = document.getElementById('greeting');
    if (el) el.textContent = g + (name ? ', ' + name : '') + '.... here are your available surveys';
}

function renderStats() {
    var surveys = window.SURVEYS || [];
    var active  = surveys.filter(function(s) { return s.status === 'active'; }).length;
    var total   = surveys.reduce(function(a, s) { return a + s.responses; }, 0);
    var el = document.getElementById('headerStats');
    if (!el) return;
    el.innerHTML =
        '<div class="stat-item"><div class="stat-value">' + active + '</div><div class="stat-label">Active</div></div>' +
        '<div class="stat-item"><div class="stat-value">' + total + '</div><div class="stat-label">Responses</div></div>' +
        '<div class="stat-item"><div class="stat-value">' + surveys.length + '</div><div class="stat-label">Total</div></div>';
}

function renderFilters() {
    var cats = ['All', 'Active', 'Upcoming'];
    var el = document.getElementById('filterTabs');
    if (!el) return;
    el.innerHTML = cats.map(function(c) {
        var val = c.toLowerCase();
        return '<button class="filter-tab' + (val === currentFilter ? ' active' : '') +
               '" onclick="setFilter(\'' + val + '\')">' + c + '</button>';
    }).join('');
}

function setFilter(f) {
    currentFilter = f;
    renderFilters();
    filterSurveys();
}

function filterSurveys() {
    var surveys = window.SURVEYS || [];
    var q = (document.getElementById('searchInput').value || '').toLowerCase().trim();
    var filtered = surveys.filter(function(s) {
        var matchFilter = currentFilter === 'all' || s.status === currentFilter;
        var matchSearch = !q ||
            s.title.toLowerCase().indexOf(q) !== -1 ||
            s.category.toLowerCase().indexOf(q) !== -1 ||
            s.description.toLowerCase().indexOf(q) !== -1;
        return matchFilter && matchSearch;
    });
    renderSurveyCards(filtered);
}

function renderSurveys() {
    renderSurveyCards(window.SURVEYS || []);
}

function renderSurveyCards(list) {
    var grid  = document.getElementById('surveyGrid');
    var empty = document.getElementById('emptyState');
    if (!grid) return;

    if (!list.length) {
        grid.innerHTML = '';
        if (empty) empty.style.display = 'block';
        return;
    }

    if (empty) empty.style.display = 'none';

    var colorMap = {
        'HR': '#34D399', 'Human Resources': '#34D399',
        'Product': '#A78BFA', 'Events': '#FBBF24',
        'Training': '#FB7185', 'Learning & Dev': '#FB7185',
        'General': '#60A5FA'
    };

    var iconMap = {
        'HR': 'fa-users', 'Human Resources': 'fa-users',
        'Product': 'fa-mobile-screen-button', 'Events': 'fa-calendar-star',
        'Training': 'fa-graduation-cap', 'Learning & Dev': 'fa-graduation-cap',
        'General': 'fa-clipboard-list'
    };

    grid.innerHTML = list.map(function(s) {
        var color   = colorMap[s.category] || '#34D399';
        var icon    = iconMap[s.category] || 'fa-clipboard-list';
        var pct     = s.maxResponses > 0 ? Math.round((s.responses / s.maxResponses) * 100) : 0;
        var canTake = s.status === 'active' && !s.alreadyDone;
        var statusClass = 'status-' + s.status;
        var statusLabel = s.status.charAt(0).toUpperCase() + s.status.slice(1);

        var actionBtn = s.alreadyDone
            ? '<span class="btn-take" style="opacity:0.5;cursor:default"><i class="fas fa-check"></i> Completed</span>'
            : canTake
                ? '<a href="' + s.url + '" class="btn-take">Begin Survey <i class="fas fa-arrow-right"></i></a>'
                : '<span class="btn-take" style="opacity:0.4;cursor:not-allowed">Coming Soon</span>';

        return '<div class="survey-card" style="--card-accent:' + color + '">' +
            '<div class="card-top">' +
                '<span class="card-category" style="--cat-bg:' + color + '18;--cat-color:' + color + '">' +
                    '<i class="fas ' + icon + '"></i> ' + s.category +
                '</span>' +
                '<span class="card-status ' + statusClass + '"><span class="dot"></span> ' + statusLabel + '</span>' +
            '</div>' +
            '<h3 class="card-title">' + escHtml(s.title) + '</h3>' +
            '<p class="card-desc">' + escHtml(s.description) + '</p>' +
            '<div class="card-meta">' +
                '<span class="meta-item"><i class="fas fa-clock"></i> ' + s.estimatedMin + ' min</span>' +
                '<span class="meta-item"><i class="fas fa-list-check"></i> ' + s.questionCount + ' questions</span>' +
                '<span class="card-deadline"><i class="fas fa-calendar"></i> ' + s.deadline + '</span>' +
            '</div>' +
            '<div class="card-progress">' +
                '<div class="progress-header">' +
                    '<span class="progress-label">' + s.responses + (s.maxResponses ? ' / ' + s.maxResponses : '') + ' responses</span>' +
                    '<span class="progress-label">' + pct + '%</span>' +
                '</div>' +
                '<div class="progress-track-mini"><div class="progress-fill-mini" style="width:' + pct + '%"></div></div>' +
            '</div>' +
            '<div class="card-footer">' +
                '<div class="card-author">' +
                    '<div class="author-avatar" style="background:' + color + '">' + s.author.charAt(0) + '</div> ' + escHtml(s.author) +
                '</div>' +
                actionBtn +
            '</div>' +
        '</div>';
    }).join('');
}

/* ═══════════════════════════════════════
   SURVEY TAKING (used on show.blade.php)
   ═══════════════════════════════════════ */

function startSurveyFromData(data) {
    currentSurvey  = data;
    currentQIndex  = 0;
    answers        = {};
    isReview       = false;
    startTime      = Date.now();
    slideDirection = 1;

    var nameEl = document.getElementById('surveyName');
    if (nameEl) nameEl.textContent = data.title;

    renderQuestion();
    renderNavDots();
    updateProgress();
    updateTimeEstimate();

    // Exit button
    var btnExit = document.getElementById('btnExit');
    if (btnExit) {
        btnExit.addEventListener('click', showExitModal);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', handleKeydown);
}

/* ─── RENDER QUESTION ─── */
function renderQuestion() {
    var area = document.getElementById('questionArea');
    if (!area) return;

    if (isReview) {
        area.innerHTML = renderReview();
        updateNavForReview();
        return;
    }

    var q         = currentSurvey.questions[currentQIndex];
    var tag       = q.required
        ? '<span class="question-required">Required</span>'
        : '<span class="question-optional">Optional</span>';
    var animClass = slideDirection >= 0 ? 'slideIn' : 'slideInReverse';

    area.innerHTML =
        '<div class="question-slide" style="animation-name:' + animClass + '">' +
            '<div class="question-number">Question ' + (currentQIndex + 1) + ' of ' + currentSurvey.questions.length + ' ' + tag + '</div>' +
            '<h2 class="question-text">' + escHtml(q.text) + '</h2>' +
            renderQuestionBody(q) +
        '</div>';

    bindQuestionEvents(q);
    updateNavButtons();
    updateCounter();
}

function renderQuestionBody(q) {
    var saved = answers[q.id];
    switch (q.type) {
        case 'single-choice': return renderSingleChoice(q, saved);
        case 'multi-choice':  return renderMultiChoice(q, saved);
        case 'rating':        return renderRating(q, saved);
        case 'nps':           return renderNPS(q, saved);
        case 'likert':        return renderLikert(q, saved);
        case 'slider':        return renderSlider(q, saved);
        case 'text-short':    return renderTextShort(q, saved);
        case 'text-long':     return renderTextLong(q, saved);
        default:              return '<p style="color:var(--text-3)">Unknown question type: ' + q.type + '</p>';
    }
}

/* ─── QUESTION TYPES ─── */
function renderSingleChoice(q, saved) {
    return '<div class="choice-list">' +
        q.options.map(function(opt, i) {
            var sel = saved === opt ? ' selected' : '';
            return '<div class="choice-item' + sel + '" data-value="' + escHtml(opt) + '" onclick="selectSingle(this)">' +
                '<div class="choice-radio"></div>' +
                '<span class="choice-label">' + escHtml(opt) + '</span>' +
                '<span class="choice-key">' + (i + 1) + '</span>' +
            '</div>';
        }).join('') +
    '</div>';
}

function selectSingle(el) {
    el.parentElement.querySelectorAll('.choice-item').forEach(function(i) { i.classList.remove('selected'); });
    el.classList.add('selected');
    saveAnswer(el.getAttribute('data-value'));
}

function renderMultiChoice(q, saved) {
    var selected = saved || [];
    return '<div class="multi-grid">' +
        q.options.map(function(opt) {
            var sel = selected.indexOf(opt) !== -1 ? ' selected' : '';
            return '<div class="multi-item' + sel + '" data-value="' + escHtml(opt) + '" onclick="toggleMulti(this)">' +
                '<span class="multi-check"><i class="fas fa-check"></i></span>' +
                '<span>' + escHtml(opt) + '</span>' +
            '</div>';
        }).join('') +
    '</div>';
}

function toggleMulti(el) {
    el.classList.toggle('selected');
    var q = currentSurvey.questions[currentQIndex];
    var vals = [];
    document.querySelectorAll('.multi-item.selected').forEach(function(item) {
        vals.push(item.getAttribute('data-value'));
    });
    answers[q.id] = vals.length > 0 ? vals : undefined;
    flashAutosave();
    renderNavDots();
}

function renderRating(q, saved) {
    var labels = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
    var html = '<div class="star-rating">';
    for (var i = 1; i <= (q.maxRating || 5); i++) {
        var sel = saved && i <= saved ? ' selected' : '';
        html += '<button class="star-btn' + sel + '" data-val="' + i + '" onmouseenter="hoverStar(' + i + ')" onmouseleave="unhoverStars()" onclick="selectStar(' + i + ')"><i class="fas fa-star"></i></button>';
    }
    html += '<span class="star-label" id="starLabel">' + (saved ? (labels[saved] || '') : '') + '</span>';
    html += '</div>';
    return html;
}

function hoverStar(n) {
    document.querySelectorAll('.star-btn').forEach(function(btn) {
        parseInt(btn.getAttribute('data-val')) <= n ? btn.classList.add('hovered') : btn.classList.remove('hovered');
    });
}

function unhoverStars() {
    document.querySelectorAll('.star-btn').forEach(function(btn) { btn.classList.remove('hovered'); });
}

function selectStar(n) {
    var labels = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
    document.querySelectorAll('.star-btn').forEach(function(btn) {
        var v = parseInt(btn.getAttribute('data-val'));
        if (v <= n) { btn.classList.add('selected'); btn.classList.add('pop'); setTimeout(function() { btn.classList.remove('pop'); }, 300); }
        else btn.classList.remove('selected');
    });
    var label = document.getElementById('starLabel');
    if (label) label.textContent = labels[n] || '';
    saveAnswer(n);
}

function renderNPS(q, saved) {
    var html = '<div class="nps-container"><div class="nps-scale">';
    for (var i = 0; i <= 10; i++) {
        var sel     = saved === i ? ' selected' : '';
        var bg      = getNPSColor(i);
        var selStyle = saved === i ? 'background:' + bg + ';border-color:' + bg : '';
        html += '<button class="nps-btn' + sel + '" data-val="' + i + '" style="' + selStyle + '" onclick="selectNPS(this,' + i + ')">' + i + '</button>';
    }
    html += '</div><div class="nps-labels"><span>Not at all likely</span><span>Extremely likely</span></div></div>';
    return html;
}

function getNPSColor(n) {
    if (n <= 6) return '#EF4444';
    if (n <= 8) return '#F59E0B';
    return '#22C55E';
}

function selectNPS(el, val) {
    document.querySelectorAll('.nps-btn').forEach(function(btn) {
        btn.classList.remove('selected'); btn.style.background = ''; btn.style.borderColor = '';
    });
    el.classList.add('selected');
    el.style.background = getNPSColor(val);
    el.style.borderColor = getNPSColor(val);
    saveAnswer(val);
}

function renderLikert(q, saved) {
    var scale  = q.scale  || ['Strongly Disagree','Disagree','Neutral','Agree','Strongly Agree'];
    var emojis = q.emojis || [];
    return '<div class="likert-scale">' +
        scale.map(function(label, i) {
            var sel   = saved === label ? ' selected' : '';
            var emoji = emojis[i] || '';
            return '<div class="likert-item' + sel + '" data-value="' + escHtml(label) + '" onclick="selectLikert(this)">' +
                (emoji ? '<span class="likert-emoji">' + emoji + '</span>' : '') +
                '<span class="likert-label">' + escHtml(label) + '</span>' +
            '</div>';
        }).join('') +
    '</div>';
}

function selectLikert(el) {
    document.querySelectorAll('.likert-item').forEach(function(i) { i.classList.remove('selected'); });
    el.classList.add('selected');
    saveAnswer(el.getAttribute('data-value'));
}

function renderSlider(q, saved) {
    var val = saved !== undefined ? saved : (q.defaultVal || q.min || 0);
    return '<div class="slider-container">' +
        '<div class="slider-value-display">' +
            '<span class="slider-big-value" id="sliderVal">' + val + '</span>' +
            '<span class="slider-unit">' + (q.unit || '') + '</span>' +
        '</div>' +
        '<div class="slider-input-wrap">' +
            '<input type="range" min="' + (q.min || 0) + '" max="' + (q.max || 10) + '" step="' + (q.step || 1) + '" value="' + val + '" oninput="updateSlider(this)">' +
        '</div>' +
        '<div class="slider-labels"><span>' + (q.min || 0) + (q.unit ? ' ' + q.unit : '') + '</span><span>' + (q.max || 10) + (q.unit ? ' ' + q.unit : '') + '</span></div>' +
    '</div>';
}

function updateSlider(input) {
    var el = document.getElementById('sliderVal');
    if (el) el.textContent = input.value;
    var q   = currentSurvey.questions[currentQIndex];
    var pct = ((input.value - (q.min || 0)) / ((q.max || 10) - (q.min || 0))) * 100;
    input.style.background = 'linear-gradient(to right, var(--accent) 0%, var(--accent) ' + pct + '%, var(--bg-input) ' + pct + '%, var(--bg-input) 100%)';
    saveAnswer(parseInt(input.value));
}

function renderTextShort(q, saved) {
    return '<div class="text-input-wrap">' +
        '<input type="text" class="text-input" id="textInput" placeholder="' + escHtml(q.placeholder || 'Type here...') + '" value="' + escHtml(saved || '') + '" oninput="saveTextAnswer(this)" style="font-size:16px">' +
    '</div>';
}

function renderTextLong(q, saved) {
    var maxLen = q.maxLength || 500;
    var curLen = saved ? saved.length : 0;
    return '<div class="text-input-wrap">' +
        '<textarea class="text-input" id="textInput" placeholder="' + escHtml(q.placeholder || 'Type here...') + '" maxlength="' + maxLen + '" oninput="saveTextAnswer(this);updateCharCount(this,' + maxLen + ')" style="font-size:16px">' + escHtml(saved || '') + '</textarea>' +
        '<div class="char-count" id="charCount">' + curLen + ' / ' + maxLen + '</div>' +
    '</div>';
}

function saveTextAnswer(input) {
    var q   = currentSurvey.questions[currentQIndex];
    var val = input.value.trim();
    answers[q.id] = val || undefined;
    flashAutosave();
    renderNavDots();
}

function updateCharCount(textarea, max) {
    var el  = document.getElementById('charCount');
    var len = textarea.value.length;
    el.textContent = len + ' / ' + max;
    el.className   = 'char-count';
    if (len >= max) el.classList.add('at-limit');
    else if (len >= max * 0.85) el.classList.add('near-limit');
}

function saveAnswer(val) {
    var q = currentSurvey.questions[currentQIndex];
    answers[q.id] = val;
    flashAutosave();
    renderNavDots();
}

function bindQuestionEvents(q) {
    if (q.type === 'slider') {
        var rangeInput = document.querySelector('input[type=range]');
        if (rangeInput) updateSlider(rangeInput);
    }
}

function flashAutosave() {
    var el = document.getElementById('autosave');
    if (!el) return;
    el.classList.add('visible');
    setTimeout(function() { el.classList.remove('visible'); }, 1500);
}

/* ─── NAVIGATION ─── */
function goQuestion(dir) {
    if (isReview && dir === -1) {
        isReview      = false;
        currentQIndex = currentSurvey.questions.length - 1;
        slideDirection = -1;
        renderQuestion();
        renderNavDots();
        updateProgress();
        return;
    }
    if (isReview) return;

    if (dir === 1 && currentQIndex === currentSurvey.questions.length - 1) {
        isReview       = true;
        slideDirection = 1;
        renderQuestion();
        updateProgress();
        return;
    }

    var nextIdx = currentQIndex + dir;
    if (nextIdx < 0 || nextIdx >= currentSurvey.questions.length) return;

    slideDirection = dir;
    currentQIndex  = nextIdx;
    renderQuestion();
    renderNavDots();
    updateProgress();
}

function jumpToQuestion(idx) {
    if (idx === currentQIndex && !isReview) return;
    slideDirection = idx > currentQIndex ? 1 : -1;
    isReview       = false;
    currentQIndex  = idx;
    renderQuestion();
    renderNavDots();
    updateProgress();
}

function updateNavButtons() {
    var prev = document.getElementById('btnPrev');
    var next = document.getElementById('btnNext');
    if (!prev || !next) return;

    prev.style.visibility = currentQIndex === 0 ? 'hidden' : 'visible';
    next.innerHTML = currentQIndex === currentSurvey.questions.length - 1
        ? 'Review <i class="fas fa-list-check"></i>'
        : 'Next <i class="fas fa-arrow-right"></i>';

    var existing = document.querySelector('.btn-submit-final');
    if (existing) existing.remove();
    next.style.display = '';
}

function updateNavForReview() {
    var prev = document.getElementById('btnPrev');
    var next = document.getElementById('btnNext');
    var nav  = document.getElementById('surveyNav');
    if (!prev || !next || !nav) return;

    prev.style.visibility = 'visible';
    prev.innerHTML        = '<i class="fas fa-arrow-left"></i> Back';
    next.style.display    = 'none';

    if (!nav.querySelector('.btn-submit-final')) {
        var btn       = document.createElement('button');
        btn.className = 'btn-submit-final';
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Survey';
        btn.onclick   = submitSurvey;
        nav.appendChild(btn);
    }
}

function renderNavDots() {
    var el = document.getElementById('navDots');
    if (!el || !currentSurvey) return;
    el.innerHTML = currentSurvey.questions.map(function(q, i) {
        var cls = 'nav-dot';
        if (i === currentQIndex && !isReview) cls += ' current';
        if (answers[q.id] !== undefined) cls += ' answered';
        return '<button class="' + cls + '" onclick="jumpToQuestion(' + i + ')"></button>';
    }).join('');
}

function updateProgress() {
    var el  = document.getElementById('progressFill');
    if (!el) return;
    var pct = isReview ? 100 : Math.round((currentQIndex / currentSurvey.questions.length) * 100);
    el.style.width = pct + '%';
}

function updateCounter() {
    var el = document.getElementById('surveyCounter');
    if (el) el.textContent = 'Question ' + (currentQIndex + 1) + ' of ' + currentSurvey.questions.length;
}

function updateTimeEstimate() {
    var el = document.getElementById('timeRemaining');
    if (!el) return;
    var remaining = Math.max(0, currentSurvey.questions.length - Object.keys(answers).length);
    var mins      = Math.ceil(remaining * 0.5);
    el.querySelector('span').textContent = mins > 0 ? '~' + mins + ' min left' : 'Almost done';
}

/* ─── REVIEW SCREEN ─── */
function renderReview() {
    var html = '<div class="review-container">' +
        '<h2 class="review-heading">Review Your Answers</h2>' +
        '<p class="review-subtitle">Click any answer to edit it before submitting.</p>' +
        '<div class="review-list">';

    currentSurvey.questions.forEach(function(q, i) {
        var ans     = answers[q.id];
        var ansText = formatAnswer(q, ans);
        var skipped = ans === undefined;

        html += '<div class="review-item" onclick="jumpToQuestion(' + i + ')">' +
            '<div class="review-q-num">Question ' + (i + 1) + '</div>' +
            '<div class="review-q-text">' + escHtml(q.text) + '</div>' +
            '<div class="review-answer' + (skipped ? ' skipped' : '') + '">' +
                (skipped ? 'Skipped' : ansText) +
            '</div>' +
        '</div>';
    });

    html += '</div></div>';
    return html;
}

function formatAnswer(q, ans) {
    if (ans === undefined) return '';
    switch (q.type) {
        case 'single-choice': return escHtml(String(ans));
        case 'multi-choice':  return escHtml(Array.isArray(ans) ? ans.join(', ') : String(ans));
        case 'rating':
            var stars = '';
            for (var i = 0; i < (q.maxRating || 5); i++) stars += i < ans ? '★' : '☆';
            return stars + ' (' + ans + '/' + (q.maxRating || 5) + ')';
        case 'nps':      return ans + '/10';
        case 'likert':   return escHtml(String(ans));
        case 'slider':   return ans + (q.unit ? ' ' + q.unit : '');
        case 'text-short': return escHtml(String(ans));
        case 'text-long':
            var str = String(ans);
            return escHtml(str.length > 80 ? str.substring(0, 80) + '...' : str);
        default: return escHtml(String(ans));
    }
}

/* ─── SUBMIT ─── */
function submitSurvey() {
    var required  = currentSurvey.questions.filter(function(q) { return q.required; });
    var unanswered = required.filter(function(q) { return answers[q.id] === undefined; });

    if (unanswered.length > 0) {
        showToast('Please answer all required questions (' + unanswered.length + ' remaining)', 'info');
        jumpToQuestion(currentSurvey.questions.indexOf(unanswered[0]));
        return;
    }

    var elapsed = Math.round((Date.now() - startTime) / 1000);

    var btn = document.querySelector('.btn-submit-final');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...'; }

    fetch(currentSurvey.submitUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.APP.csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            answers:    answers,
            time_taken: elapsed
        })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            window.location.href = data.redirect || currentSurvey.thankyouUrl;
        } else {
            showToast(data.message || 'Submission failed. Please try again.', 'error');
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Survey'; }
        }
    })
    .catch(function() {
        showToast('Server error. Please try again.', 'error');
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Survey'; }
    });
}

/* ─── EXIT MODAL ─── */
function showExitModal() {
    var overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.innerHTML =
        '<div class="modal-card">' +
            '<h3 class="modal-title">Leave this survey?</h3>' +
            '<p class="modal-text">Your progress won\'t be saved. You can retake the survey anytime.</p>' +
            '<div class="modal-btns">' +
                '<button class="btn-modal-cancel" onclick="this.closest(\'.modal-overlay\').remove()">Keep Going</button>' +
                '<button class="btn-modal-confirm" onclick="window.location.href=\'' + window.APP.routes.surveysIndex + '\'">Leave</button>' +
            '</div>' +
        '</div>';
    document.body.appendChild(overlay);
}

/* ─── KEYBOARD SHORTCUTS ─── */
function handleKeydown(e) {
    if (!currentSurvey || isReview) return;
    var q           = currentSurvey.questions[currentQIndex];
    var isTextFocus = document.activeElement &&
        (document.activeElement.tagName === 'INPUT' || document.activeElement.tagName === 'TEXTAREA');

    if ((e.key === 'ArrowRight' || (e.key === 'Enter' && !isTextFocus)) && !isTextFocus) {
        e.preventDefault(); goQuestion(1); return;
    }
    if (e.key === 'ArrowLeft' && !isTextFocus) {
        e.preventDefault(); goQuestion(-1); return;
    }
    if (isTextFocus) return;

    if (q.type === 'single-choice') {
        var num   = parseInt(e.key);
        var items = document.querySelectorAll('.choice-item');
        if (num >= 1 && num <= q.options.length && items[num - 1]) selectSingle(items[num - 1]);
    }

    if (q.type === 'rating') {
        var starNum = parseInt(e.key);
        if (starNum >= 1 && starNum <= (q.maxRating || 5)) selectStar(starNum);
    }

    if (q.type === 'nps') {
        var npsNum = e.key === '0' ? 0 : parseInt(e.key);
        var btns   = document.querySelectorAll('.nps-btn');
        if (!isNaN(npsNum) && npsNum >= 0 && npsNum <= 9 && btns[npsNum]) selectNPS(btns[npsNum], npsNum);
    }
}

/* ─── TOAST ─── */
function showToast(msg, type) {
    var container = document.getElementById('toastContainer');
    if (!container) return;
    var toast     = document.createElement('div');
    toast.className = 'toast';
    var iconMap = { success: 'fa-check', error: 'fa-xmark', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    toast.innerHTML =
        '<div class="toast-icon-wrap ' + (type || 'info') + '"><i class="fas ' + (iconMap[type] || 'fa-info-circle') + '"></i></div>' +
        '<span class="toast-msg">' + msg + '</span>';
    container.appendChild(toast);
    setTimeout(function() {
        toast.classList.add('out');
        setTimeout(function() { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 250);
    }, 3500);
}

/* ─── UTILS ─── */
function escHtml(s) {
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}