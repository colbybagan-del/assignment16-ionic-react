
import { useEffect, useState } from 'react';
import {
  IonContent,
  IonHeader,
  IonPage,
  IonTitle,
  IonToolbar,
  IonCard,
  IonCardHeader,
  IonCardTitle,
  IonCardContent,
  IonImg,
  IonText,
  IonSpinner,
} from '@ionic/react';

interface Movie {
  ID: string;
  post_title: string;
  post_content: string;
  genre: string;
  release_year: string;
  rating: string;
  director: string;
  image_url: string;
}

const Tab1: React.FC = () => {
  const [movies, setMovies] = useState<Movie[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const apiUrl = `https://dev-assignment11sql.pantheonsite.io/wp-json/twentytwentyfive-child/v1/movies?cors_test=${Date.now()}`;

    fetch(apiUrl, { cache: 'no-store' })
      .then((response) => {
        if (!response.ok) {
          throw new Error('Could not load movies.');
        }
        return response.json();
      })
      .then((data) => setMovies(data))
      .catch(() => setError('Unable to load movies. Please try again.'))
      .finally(() => setLoading(false));
  }, []);

  return (
    <IonPage>
      <IonHeader>
        <IonToolbar>
          <IonTitle>Movies</IonTitle>
        </IonToolbar>
      </IonHeader>

      <IonContent className="ion-padding">
        {loading && <IonSpinner />}
        {error && <IonText color="danger">{error}</IonText>}

        {movies.map((movie) => (
          <IonCard key={movie.ID}>
            <IonImg src={movie.image_url} alt={movie.post_title} />
            <IonCardHeader>
              <IonCardTitle>{movie.post_title}</IonCardTitle>
            </IonCardHeader>
            <IonCardContent>
              <p><strong>Genre:</strong> {movie.genre}</p>
              <p><strong>Release Year:</strong> {movie.release_year}</p>
              <p><strong>Rating:</strong> {movie.rating}/10</p>
              <p><strong>Director:</strong> {movie.director}</p>
            </IonCardContent>
          </IonCard>
        ))}
      </IonContent>
    </IonPage>
  );
};

export default Tab1;
