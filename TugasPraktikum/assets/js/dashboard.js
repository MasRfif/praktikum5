tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary: "#B45309",
        "dark-bg": "#1C1917",
        "dark-text": "#F3F4F6",
        "card-bg-dark": "#292524",
      },
      fontFamily: {
        title: ["Playfair Display", "serif"],
        body: ["DM Sans", "sans-serif"],
      },
    },
  },
};

function openModal(mode, data = null) {
  document.getElementById("modal").classList.remove("hidden");
  document.getElementById("modal-title").textContent =
    mode === "edit" ? "Edit Event" : "Tambah Event Baru";
  document.getElementById("modal-submit-btn").textContent =
    mode === "edit" ? "Simpan Perubahan" : "Simpan Event";

  if (mode === "edit" && data) {
    document.getElementById("form-mode").value = "edit";
    document.getElementById("form-event-id").value = data.id;
    document.getElementById("form-title").value = data.title;
    document.getElementById("form-date").value = data.date;
    document.getElementById("form-organizer").value = data.organizer;
    document.getElementById("form-status").value = data.status;
    document.getElementById("image-preview").style.display = data.image
      ? "block"
      : "none";
    if (data.image) {
      document.getElementById("image-preview").src = "uploads/" + data.image;
    }
  } else {
    document.getElementById("form-mode").value = "create";
    document.getElementById("form-event-id").value = "";
    document.getElementById("event-form").reset();
    document.getElementById("image-preview").style.display = "none";
  }
}

function closeModal() {
  document.getElementById("modal").classList.add("hidden");
}

function previewImage(input) {
  const preview = document.getElementById("image-preview");
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function (e) {
      preview.src = e.target.result;
      preview.style.display = "block";
    };
    reader.readAsDataURL(input.files[0]);
  }
}

function confirmDelete(id, title) {
  if (confirm('Yakin ingin menghapus event "' + title + '"?')) {
    window.location.href =
      "admin_dashboard.php?page=event&action=delete&id=" + id;
  }
}

window.addEventListener("click", function (e) {
  const modal = document.getElementById("modal");
  if (modal && e.target === modal) {
    closeModal();
  }
});

window.addEventListener("DOMContentLoaded", function () {
  const alert = document.getElementById("flash-alert");
  if (alert) {
    setTimeout(function () {
      alert.style.transition = "opacity 0.5s";
      alert.style.opacity = "0";
      setTimeout(function () {
        alert.remove();
      }, 500);
    }, 4000);
  }
});
