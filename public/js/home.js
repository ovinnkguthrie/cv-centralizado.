const profileGrid = document.querySelector('#profiles');
const homeError = document.querySelector('#home-error');

function renderProfileCard(profile) {
  const card = makeElement('article', 'profile-card');
  const avatar = makeElement('div', 'avatar avatar-large');
  if (profile.foto_url) {
    const photo = makeElement('img');
    photo.src = profile.foto_url;
    photo.alt = `Fotografía de ${profile.nombre_completo}`;
    photo.addEventListener('error', () => photo.remove());
    avatar.append(photo);
  } else {
    avatar.textContent = profile.nombre_completo.split(/\s+/).map(part => part[0]).slice(0, 2).join('').toUpperCase();
  }
  const body = makeElement('div', 'profile-card-body');
  body.append(makeElement('p', 'eyebrow', profile.titulo || 'Integrante del equipo'));
  body.append(makeElement('h3', '', profile.nombre_completo));
  body.append(makeElement('p', 'card-description', profile.biografia || 'Conoce su formación, habilidades y proyectos.'));
  const link = makeElement('a', 'text-link', 'Ver currículum →');
  link.href = `/perfil.html?id=${encodeURIComponent(profile.id)}`;
  body.append(link);
  card.append(avatar, body);
  return card;
}

if (profileGrid) {
  apiFetch('/perfiles', { auth: false }).then(profiles => {
    profileGrid.replaceChildren();
    if (!profiles.length) {
      profileGrid.append(makeElement('p', 'status', 'Aún no hay perfiles publicados.'));
      return;
    }
    profiles.forEach(profile => profileGrid.append(renderProfileCard(profile)));
  }).catch(error => {
    profileGrid.replaceChildren();
    showNotice(homeError, `No se pudieron cargar los perfiles: ${error.message}`);
  });
}
