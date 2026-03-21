document.addEventListener('DOMContentLoaded', function () {
  const filterButtons = Array.from(document.querySelectorAll('[data-story-filter]'));
  const storyCards = Array.from(document.querySelectorAll('.story-card'));
  const scrollButtons = Array.from(document.querySelectorAll('[data-story-scroll-target]'));
  const scrollTopButtons = Array.from(document.querySelectorAll('[data-story-scroll-top]'));

  const values = function (datasetValue) {
    return (datasetValue || '')
      .split(',')
      .map(function (value) { return value.trim().toLowerCase(); })
      .filter(Boolean);
  };

  const matchesFilter = function (card, filter) {
    if (filter === 'all') {
      return true;
    }

    if (filter.startsWith('age ')) {
      return (card.dataset.storyAge || '').trim().toLowerCase() === filter.replace('age ', '');
    }

    if (values(card.dataset.storyLanguage).includes(filter)) {
      return true;
    }

    return values(card.dataset.storyDay).includes(filter);
  };

  filterButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      const selectedFilter = (button.dataset.storyFilter || '').trim().toLowerCase();

      filterButtons.forEach(function (item) {
        item.classList.toggle('active', item === button);
      });

      storyCards.forEach(function (card) {
        card.hidden = !matchesFilter(card, selectedFilter);
      });
    });
  });

  scrollButtons.forEach(function (button) {
    button.addEventListener('click', function (event) {
      const targetId = button.dataset.storyScrollTarget || '';
      const target = document.getElementById(targetId);

      if (target === null) {
        return;
      }

      event.preventDefault();
      const targetTop = target.getBoundingClientRect().top + window.scrollY - 72;
      window.scrollTo({ top: targetTop, behavior: 'smooth' });
    });
  });

  scrollTopButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });
});