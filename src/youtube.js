// Renvoie l'identifiant de la vidéo si le lien vient de YouTube, sinon null
export function youtubeId(lien) {
  let url;
  try {
    url = new URL(lien);
  } catch {
    return null;
  }
  const site = url.hostname.replace(/^(www|m|music)\./, '');
  let id = null;
  if (site === 'youtu.be') {
    id = url.pathname.split('/')[1];
  } else if (site === 'youtube.com') {
    const [, type, valeur] = url.pathname.split('/');
    id = type === 'watch' ? url.searchParams.get('v') : ['shorts', 'embed', 'live'].includes(type) ? valeur : null;
  }
  return /^[\w-]{11}$/.test(id || '') ? id : null;
}

let chargement = null;

// Charge une seule fois le lecteur officiel de YouTube
export function chargerYoutube() {
  if (!chargement) {
    chargement = new Promise((resolve, reject) => {
      window.onYouTubeIframeAPIReady = () => resolve(window.YT);
      const script = document.createElement('script');
      script.src = 'https://www.youtube.com/iframe_api';
      script.onerror = () => {
        chargement = null; // permet de réessayer plus tard
        script.remove();
        reject(new Error('YouTube est inaccessible'));
      };
      document.head.appendChild(script);
    });
  }
  return chargement;
}
