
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

interface Game {
  ID: string;
  post_title: string;
  post_content: string;
  genre: string;
  release_year: string;
  rating: string;
  developer: string;
  image_url: string;
}

const Tab3: React.FC = () => {
  const [games, setGames] = useState<Game[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const apiUrl = `https://dev-assignment11sql.pantheonsite.io/wp-json/twentytwentyfive-child/v1/games?cors_test=${Date.now()}`;

    fetch(apiUrl, { cache: 'no-store' })
      .then((response) => {
        if (!response.ok) {
          throw new Error('Could not load games.');
        }
        return response.json();
      })
      .then((data) => setGames(data))
      .catch(() => setError('Unable to load games. Please try again.'))
      .finally(() => setLoading(false));
  }, []);

  return (
    <IonPage>
      <IonHeader>
        <IonToolbar>
          <IonTitle>Games</IonTitle>
        </IonToolbar>
      </IonHeader>

      <IonContent className="ion-padding">
        {loading && <IonSpinner />}
        {error && <IonText color="danger">{error}</IonText>}

        {games.map((game) => (
          <IonCard key={game.ID}>
            <IonImg src={game.image_url} alt={game.post_title} />
            <IonCardHeader>
              <IonCardTitle>{game.post_title}</IonCardTitle>
            </IonCardHeader>
            <IonCardContent>
              <p><strong>Genre:</strong> {game.genre}</p>
              <p><strong>Release Year:</strong> {game.release_year}</p>
              <p><strong>Rating:</strong> {game.rating}/10</p>
              <p><strong>Developer:</strong> {game.developer}</p>
            </IonCardContent>
          </IonCard>
        ))}
      </IonContent>
    </IonPage>
  );
};

export default Tab3;
