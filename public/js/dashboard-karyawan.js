(function () {
    var workspace = document.querySelector('.kw-workspace');
    if (!workspace) return;

    var filterButtons = workspace.querySelectorAll('.kw-filter-btn');
    var taskCards = workspace.querySelectorAll('.kw-task-card');
    var emptyNotice = workspace.querySelector('#kwFilterEmpty');

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var selected = this.getAttribute('data-filter');

            filterButtons.forEach(function (btn) {
                btn.classList.remove('is-active');
            });
            this.classList.add('is-active');

            var visibleCount = 0;
            taskCards.forEach(function (card) {
                var status = card.getAttribute('data-status');
                if (selected === 'all' || status === selected) {
                    card.classList.remove('is-hidden');
                    visibleCount++;
                } else {
                    card.classList.add('is-hidden');
                }
            });

            if (emptyNotice) {
                if (taskCards.length > 0 && visibleCount === 0) {
                    emptyNotice.classList.add('is-visible');
                } else {
                    emptyNotice.classList.remove('is-visible');
                }
            }
        });
    });
})();
