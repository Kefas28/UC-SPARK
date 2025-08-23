@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">KUESIONER MAHASISWA TERHADAP FASILITAS DAN LAYANAN KAMPUS</h5>
                <form method="POST" action="{{ route('mahasiswa.penilaian.store') }}">
                    @csrf
                    <div class="card-body">
                        @foreach ($categories as $category)
                            <h5>{{ $category->name }}</h5>
                            @foreach ($category->questions as $question)
                                <div class="card mb-3">
                                    <div class="card-header">{{ $question->question_text }}</div>
                                    <div class="card-body">
                                        <input type="hidden" name="questions[{{ $question->id }}]" value="">
                                        @if ($question->tipe == 'jawaban')
                                            <div class="form-group">
                                                <textarea class="form-control" name="questions[{{ $question->id }}]" rows="3">{{ old("questions.$question->id") }}</textarea>
                                            </div>
                                        @elseif ($question->tipe == 'pilihan')
                                            @foreach ($question->questionOptions as $option)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="questions[{{ $question->id }}]"
                                                        id="option-{{ $option->id }}" value="{{ $option->id }}"
                                                        @if (old("questions.$question->id") == $option->id) checked @endif>
                                                    <label class="form-check-label"
                                                        for="option-{{ $option->id }}">{{ $option->option_text }}</label>
                                                </div>
                                            @endforeach
                                        @endif

                                        @if ($errors->has("questions.$question->id"))
                                            <span style="margin-top: .25rem; font-size: 80%; color: #e3342f;"
                                                role="alert">
                                                <strong>{{ $errors->first("questions.$question->id") }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                    <br>
                    <div class="form-group row mb-0">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary">
                                Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
