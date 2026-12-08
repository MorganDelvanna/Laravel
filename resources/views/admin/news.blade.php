@extends('layouts.app')

@section('content')
    <div class='container'>
        <div class="row">
            <div class="col-12">
                <h1>News Items</h1>
            </div>
        </div>
        <div class="row card hidden" id="newsForm">
            <div class="col-12">                
                <form method="post" action="{{ route('news.saveNews') }}" onsubmit="tinymce.triggerSave();">
                    @csrf
                    <div style="margin-top: 5px;">
                        <label class='form-label' for="publish_date">Publish Date: </label><input class='form-control' type="text" id="publish_date" name="publish_date" value="" /><br />
                        <label class='form-label' for="header">Header: </label><input class='form-control' type="text" id="header" name="header" value="" /><br />
                        <label class='form-label' for="description">Description: </label>
                        <textarea class="form-control" id="description" name="description" rows="8"></textarea><br />
                        <label class='form-label' for="archived">Archived: </label><input class='form-check-input' type="checkbox" id="archived" name="archived" value="1" /><br />
                    </div>
                    <div>
                        <input type='submit' class='btn btn-primary' value='Save'>
                        <input type='button' class='btn btn-secondary' value='Cancel' onclick="closeNewsForm();">
                    </div>
                    <input type="hidden" id="newsID" name="newsID" value=""/>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <button type="button" class="btn btn-primary" onclick="newNewsItem();">Add New Item</button>
            </div>
        </div>
        <div class="row  align-items-center">
            <div class="col-12">
                <table class="pfgaTable">
                    <thead>
                        <tr>
                            <th>Publish Date</th>
                            <th>Header</th>
                            <th>Description</th>
                            <th>Archived</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($newsItems as $item)
                            <tr>
                                <td>{{ $item->publish_date }}</td>
                                <td>{{ $item->header }}</td>
                                <td>{{ strip_tags($item->description ?? '') }}</td>
                                <td>{{ $item->archived ? 'Yes' : 'No' }}</td>
                                <td>
                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            data-id="{{ $item->id }}"
                                            data-publish-date="{{ $item->publish_date?->format('Y-m-d') }}"
                                            data-header="{{ $item->header }}"
                                            data-description="{{ $item->description }}"
                                            data-archived="{{ $item->archived ? '1' : '0' }}"
                                            onclick="editItem(this)"
                                        >Edit</button>
                                    <form method="POST" action="{{ route('news.archiveNews', ['id' => $item->id]) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-warning">
                                        @if(!$item->archived)
                                            Archive
                                        @else
                                            Unarchive
                                        @endif
                                        </button>
                                    </form>                                    
                                    <form method="POST" action="{{ route('news.deleteNews', ['id' => $item->id]) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No calendar events found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>            
        </div>
    </div>
    <link rel="stylesheet" type="text/css" href="/js/dateTimePicker/jquery.datetimepicker.min.css" />
    <script src="/js/dateTimePicker/jquery.datetimepicker.full.min.js"></script>
    <script src="/js/tinymce/tinymce.min.js"></script>
    <script type="text/javascript">
        let newsEditorInitialization;

        function showNewsForm(description) {
            $('#newsForm').removeClass('hidden');
            const saveButton = $('#newsForm input[type="submit"]');
            saveButton.prop('disabled', true);

            if (!newsEditorInitialization) {
                newsEditorInitialization = tinymce.init({
                    selector: '#description',
                    license_key: 'gpl',
                    height: 300,
                    menubar: false,
                    plugins: 'link lists',
                    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link'
                });
            }

            newsEditorInitialization.then(([editor]) => {
                editor.setContent(description || '');
                saveButton.prop('disabled', false);
            });
        }

        function newNewsItem() {
            $('#newsID').val('');
            $('#publish_date').val('');
            $('#header').val('');
            $('#archived').prop('checked', false);
            showNewsForm('');
        }

        function editItem(button) {
            const item = button.dataset;
            $('#newsID').val(item.id);
            $('#publish_date').val(item.publishDate || '');
            $('#header').val(item.header || '');
            $('#archived').prop('checked', item.archived === '1');
            showNewsForm(item.description || '');
        }

        function closeNewsForm() {
            $('#newsForm').addClass('hidden');
        }

        $(document).ready(function () {
            $('#publish_date').datetimepicker({
                format: 'Y-m-d',
                step: 15
            });
        });
    </script>
@endsection