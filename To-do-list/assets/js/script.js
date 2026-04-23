$(document).ready(function(){

// ADD
$('#taskForm').submit(function(e){
    e.preventDefault();

    let task = $('#taskInput').val();

    $.post('add.php', {task: task}, function(id){

        let html = `
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>${task}</span>
            <div>
                <button class="btn btn-success btn-sm toggleBtn" data-id="${id}">✔</button>
                <button class="btn btn-danger btn-sm deleteBtn" data-id="${id}">✖</button>
            </div>
        </li>`;

        $('#taskList').prepend(html);
        $('#taskInput').val('');
    });
});

// DELETE
$(document).on('click','.deleteBtn',function(){
    let id = $(this).data('id');
    let li = $(this).closest('li');

    $.post('delete.php',{id:id},function(){
        li.remove();
    });
});

// TOGGLE
$(document).on('click','.toggleBtn',function(){
    let btn = $(this);
    let id = btn.data('id');
    let span = btn.closest('li').find('span');

    $.post('update.php',{id:id},function(response){

        if(response === 'completed'){
            span.addClass('text-decoration-line-through text-muted');
            btn.removeClass('btn-success').addClass('btn-secondary').text('↺');
        } else if(response === 'pending'){
            span.removeClass('text-decoration-line-through text-muted');
            btn.removeClass('btn-secondary').addClass('btn-success').text('✔');
        } else {
            alert('Update failed');
        }

    });
});

});