# Modèle livré
ingredient et dish sont reliés par recipe_item (clé composée). customer_order possède des order_item, chacun lié à dish. reservation relie order_item et ingredient avec quantité figée. stock_movement référence ingredient. Les clés étrangères empêchent la suppression des références historiques. Voir migration pour types DECIMAL et contraintes. Pas de mapping ORM livré.
