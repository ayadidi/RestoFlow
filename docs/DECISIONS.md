# Décisions
1. Le coût servi est figé dans order_item.cost au service.
2. Les pertes sont des mouvements négatifs motivés, refusés si elles empiètent sur les réservations.
3. Un menu doit être distinct d'un plat ; non implémenté.
4. Stock négatif interdit par contrôle transactionnel et contrainte SQL.
5. Allergènes absents : inconnus, jamais déclarés sûrs ; module non implémenté.
