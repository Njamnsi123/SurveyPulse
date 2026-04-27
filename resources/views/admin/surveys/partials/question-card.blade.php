<div class="bg-card p-4 rounded-2xl shadow question-card" data-id="{{ $question->id }}">
    <div class="flex items-center justify-between mb-2">
        <input type="text" name="questions[{{ $question->id }}][text]" 
               value="{{ $question->question_text }}" 
               class="w-full p-2 rounded bg-input text-white" 
               placeholder="Question Text">

        <div class="flex gap-2">
            <select name="questions[{{ $question->id }}][type]" class="p-2 rounded bg-input text-white">
                @foreach(['single_choice','multi_choice','rating','nps','text_short','text_long','likert'] as $type)
                    <option value="{{ $type }}" @selected($question->type == $type)>{{ ucfirst(str_replace('_',' ',$type)) }}</option>
                @endforeach
            </select>

            <label class="flex items-center gap-1 text-white">
                <input type="checkbox" name="questions[{{ $question->id }}][required]" value="1" @if($question->is_required) checked @endif>
                Required
            </label>

            <button class="delete-question text-red-500 hover:text-red-400">Delete</button>
        </div>
    </div>

    <!-- Options (for choice-type questions) -->
    @if(in_array($question->type, ['single_choice','multi_choice','likert']))
        <div class="options-list mt-2 space-y-2">
            @foreach($question->options as $option)
                <div class="flex gap-2 items-center">
                    <input type="text" name="questions[{{ $question->id }}][options][{{ $option->id }}][text]" 
                           value="{{ $option->option_text }}" 
                           class="flex-1 p-2 rounded bg-input text-white">

                    <button class="delete-option text-red-500 hover:text-red-400">Delete</button>
                </div>
            @endforeach
            <button class="add-option bg-secondary text-white px-3 py-1 rounded hover:opacity-90">+ Add Option</button>
        </div>
    @endif
</div>