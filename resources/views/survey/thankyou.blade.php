@extends('layouts.user')
@section('page_title', 'Thank You!')
@section('content')
<div class="view active" id="viewComplete">
  <div class="complete-wrapper" id="completeWrapper">
    <div class="check-circle">
      <svg viewBox="0 0 100 100">
        <circle class="check-circle-bg" cx="50" cy="50" r="45"/>
        <polyline class="check-mark" points="30,52 45,65 72,38"/>
      </svg>
    </div>
    <h2 class="complete-title">Thank you!</h2>
    <p class="complete-message">Your responses have been submitted successfully. Your feedback helps shape better outcomes for everyone.</p>
    <div class="complete-stats">
      <div class="complete-stat-item">
        <div class="complete-stat-val">{{ $survey->questions->count() }}</div>
        <div class="complete-stat-label">Questions</div>
      </div>
      <div class="complete-stat-item">
        <div class="complete-stat-val">{{ $survey->total_responses }}</div>
        <div class="complete-stat-label">Total Responses</div>
      </div>
      <div class="complete-stat-item">
        <div class="complete-stat-val">{{ $survey->completionRate() }}%</div>
        <div class="complete-stat-label">Completion Rate</div>
      </div>
    </div>
    <a href="{{ route('surveys.index') }}" class="btn-back-home">
      <i class="fas fa-arrow-left"></i>&nbsp; Back to Surveys
    </a>
  </div>
</div>
@endsection
@push('scripts')
<script>
window.addEventListener('load', launchConfetti);
function launchConfetti() {
  const colors=['#34D399','#FBBF24','#FB7185','#60A5FA','#A78BFA','#F97316','#22D3EE'];
  const container=document.getElementById('completeWrapper');
  for(let i=0;i<70;i++){
    const piece=document.createElement('div');
    piece.className='confetti-piece';
    const color=colors[Math.floor(Math.random()*colors.length)];
    const size=6+Math.random()*10;
    const tx=(Math.random()-0.5)*600;
    const ty=-(200+Math.random()*400);
    const tr=(Math.random()-0.5)*1080;
    const dur=1.5+Math.random()*2;
    const delay=Math.random()*0.5;
    piece.style.cssText=`width:${size}px;height:${size}px;background:${color};border-radius:${Math.random()>0.5?'50%':'2px'};left:50%;top:60%;--tx:${tx}px;--ty:${ty}px;--tr:${tr}deg;--fall-dur:${dur}s;animation-delay:${delay}s;position:fixed;z-index:200;pointer-events:none;animation:confettiFall var(--fall-dur,3s) ease-out forwards;`;
    container.appendChild(piece);
    setTimeout(()=>piece.remove(),(dur+delay)*1000+200);
  }
}
</script>
@endpush