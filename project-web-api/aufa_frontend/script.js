document.addEventListener('DOMContentLoaded', () => {
    const cardsContainer = document.getElementById('cards');
    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');
    const cancelEditBtn = document.getElementById('cancelEditBtn');

    // Open Edit modal
    cardsContainer.addEventListener('click', e => {
        if (e.target.classList.contains('editBtn')) {
            const btn = e.target;
            document.getElementById('edit_id').value = btn.dataset.id;
            document.getElementById('edit_service').value = btn.dataset.service;
            document.getElementById('edit_date').value = btn.dataset.date;
            document.getElementById('edit_time').value = btn.dataset.time;
            document.getElementById('edit_status').value = btn.dataset.status;
            editModal.style.display = 'flex';
            editModal.setAttribute('aria-hidden','false');
        }

        // Delete
        if (e.target.classList.contains('deleteBtn')) {
            const id = e.target.dataset.id;
            if (!confirm('Are you sure you want to delete this appointment?')) return;
            const formData = new FormData();
            formData.append('delete_id', id);

            fetch('', { method:'POST', body: formData })
                .then(res => res.text())
                .then(msg => {
                    alert(msg);
                    e.target.closest('.card').remove();
                })
                .catch(err => { console.error(err); alert('Failed to delete.'); });
        }
    });

    // Cancel Edit
    cancelEditBtn.addEventListener('click', () => { editModal.style.display='none'; });

    // Submit Edit
    editForm.addEventListener('submit', e => {
        e.preventDefault();
        const formData = new FormData(editForm);

        fetch('', { method:'POST', body: formData })
            .then(res => res.text())
            .then(msg => {
                alert(msg);
                const id = document.getElementById('edit_id').value;
                const card = document.querySelector(`.card button.editBtn[data-id='${id}']`).closest('.card');
                card.querySelector('p:nth-of-type(3)').innerHTML = `<strong>Service:</strong> ${document.getElementById('edit_service').value}`;
                card.querySelector('p:nth-of-type(4)').innerHTML = `<strong>Date:</strong> ${document.getElementById('edit_date').value}`;
                card.querySelector('p:nth-of-type(5)').innerHTML = `<strong>Time:</strong> ${document.getElementById('edit_time').value}`;
                card.querySelector('p:nth-of-type(6)').innerHTML = `<strong>Status:</strong> ${document.getElementById('edit_status').value}`;
                editModal.style.display = 'none';
            })
            .catch(err => { console.error(err); alert('Failed to update.'); });
    });

    // Close modal if clicked outside
    window.addEventListener('click', e => { if(e.target === editModal) editModal.style.display='none'; });
});
