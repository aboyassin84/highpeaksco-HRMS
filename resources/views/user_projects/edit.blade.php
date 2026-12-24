@extends('layouts.app')

@section('title', 'تعديل تعيين المشاريع للمستخدم')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-12 mx-auto">
            <div class="card shadow-sm">
                <div class="alert text-white text-center fw-bold bg-dark">
                    <h4 class="mb-0">✏ تعديل تعيين المشاريع للمستخدم: {{ $user->name }}</h4>
                </div>
                <div class="card-body" id="container">
                    @include('partials.alerts')

                    @if (isset($projects) && $projects->isNotEmpty())
                        <div class="alert alert-info">
                            عدد المشاريع المتاحة: {{ $projects->count() }}
                        </div>
                    @else
                        <div class="alert alert-warning">
                            لا توجد مشاريع متاحة للاختيار.
                        </div>
                    @endif

                    <form action="{{ route('user_projects.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">المشاريع:</label>
                            <select name="project_ids[]" id="project_select" class="form-control" multiple required>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ $user->projects->contains($project->id) ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                            <a href="{{ route('user_projects.index') }}" class="btn btn-secondary w-50">❌ إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing Choices.js');

            const selectElement = document.querySelector('#project_select');
            if (selectElement) {
                const choices = new Choices(selectElement, {
                    removeItemButton: true,
                    placeholderValue: 'اختر المشاريع',
                    noResultsText: 'لا توجد مشاريع متاحة',
                    noChoicesText: 'لا توجد خيارات للاختيار',
                    itemSelectText: '',
                    direction: 'rtl',
                    shouldSort: false
                });

                selectElement.addEventListener('showDropdown', function() {
                    console.log('Choices dropdown opened');
                });

                selectElement.addEventListener('hideDropdown', function() {
                    console.log('Choices dropdown closed');
                });
            } else {
                console.error('Element #project_select not found');
            }
        });

        document.addEventListener('turbolinks:load', function() {
            const selectElement = document.querySelector('#project_select');
            if (selectElement && !selectElement.classList.contains('choices__input')) {
                new Choices(selectElement, {
                    removeItemButton: true,
                    placeholderValue: 'اختر المشاريع',
                    noResultsText: 'لا توجد مشاريع متاحة',
                    noChoicesText: 'لا توجد خيارات للاختيار',
                    itemSelectText: '',
                    direction: 'rtl',
                    shouldSort: false
                });
            }
        });
    </script>

    <style>
        .choices__inner {
            min-height: 38px;
            padding: 0.375rem 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            background-color: #fff;
        }
        .choices__list--multiple .choices__item {
            background-color: #0d6efd;
            border: 1px solid #0d6efd;
            color: #fff;
            margin-right: 8px;
            margin-bottom: 4px;
            padding: 2px 8px;
            border-radius: 4px;
        }
        .choices__list--dropdown {
            z-index: 9999;
        }
        .choices[data-type*="select-multiple"] .choices__button {
            background: transparent;
            border-left: 1px solid #fff;
            margin-left: 8px;
            margin-right: 12px;
            padding-left: 8px;
            color: #fff;
            font-size: 14px;
            line-height: 1;
            background-image: none;
            text-indent: 0;
            width: auto;
            opacity: 1;
        }
        .choices[data-type*="select-multiple"] .choices__button::before {
            content: '🗑';
            display: inline-block;
            vertical-align: middle;
        }
        .choices__list--multiple .choices__item--selectable {
            padding-right: 24px;
        }
    </style>
@endsection