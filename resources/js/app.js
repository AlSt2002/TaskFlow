
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import Sortable from 'sortablejs';

const taskLists = document.querySelectorAll('.scrollable-list');

taskLists.forEach(list => {
    Sortable.create(list, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',

        onEnd: async function () {
            const rows = Array.from(list.children)
                .filter(row => row.dataset.id);

            const taskIds = rows.map(row => Number(row.dataset.id));

            rows.forEach((row, index) => {
                const priority = row.querySelector('.task-priority');

                if (priority) {
                    priority.textContent = index + 1;
                }
            });

            try {
                const response = await fetch(list.dataset.reorderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ tasks: taskIds }),
                });

                if (!response.ok) {
                    alert('Failed to save task ordering.');
                    window.location.reload();
                }
            } catch (error) {
                alert('Something went wrong while saving task ordering.');
                window.location.reload();
            }
        },
    });
});
