const dateWrapper = document.querySelector('.date-wrapper');
const headerContent = document.querySelector('.header-content h1');
if (dateWrapper && headerContent) {
  headerContent.after(dateWrapper);
}
