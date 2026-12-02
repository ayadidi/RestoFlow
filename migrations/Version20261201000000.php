<?php
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261201000000 extends AbstractMigration {
public function up(Schema $schema): void {
foreach ([
'CREATE TABLE ingredient (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, unit VARCHAR(8) NOT NULL, stock DECIMAL(16,3) NOT NULL DEFAULT 0, reserved DECIMAL(16,3) NOT NULL DEFAULT 0, cost DECIMAL(16,6) NOT NULL DEFAULT 0, minimum DECIMAL(16,3) NOT NULL DEFAULT 0, CHECK(stock >= reserved AND reserved >= 0))',
'CREATE TABLE dish (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150) NOT NULL, category VARCHAR(100) NOT NULL, price DECIMAL(12,2) NOT NULL)',
'CREATE TABLE recipe_item (dish_id INT NOT NULL, ingredient_id INT NOT NULL, quantity DECIMAL(16,3) NOT NULL, PRIMARY KEY(dish_id,ingredient_id), FOREIGN KEY(dish_id) REFERENCES dish(id), FOREIGN KEY(ingredient_id) REFERENCES ingredient(id), CHECK(quantity>0))',
'CREATE TABLE customer_order (id INT AUTO_INCREMENT PRIMARY KEY, table_number INT NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP)',
'CREATE TABLE order_item (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, dish_id INT NOT NULL, quantity INT NOT NULL, status VARCHAR(20) NOT NULL, price DECIMAL(12,2) NOT NULL, cost DECIMAL(16,6) NOT NULL DEFAULT 0, note VARCHAR(255) NOT NULL, FOREIGN KEY(order_id) REFERENCES customer_order(id), FOREIGN KEY(dish_id) REFERENCES dish(id), CHECK(quantity>0))',
'CREATE TABLE reservation (line_id INT NOT NULL, ingredient_id INT NOT NULL, quantity DECIMAL(16,3) NOT NULL, PRIMARY KEY(line_id,ingredient_id), FOREIGN KEY(line_id) REFERENCES order_item(id), FOREIGN KEY(ingredient_id) REFERENCES ingredient(id))',
'CREATE TABLE stock_movement (id INT AUTO_INCREMENT PRIMARY KEY, ingredient_id INT NOT NULL, quantity DECIMAL(16,3) NOT NULL, type VARCHAR(20) NOT NULL, actor VARCHAR(100) NOT NULL, reason VARCHAR(255) NOT NULL, reference_id INT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(ingredient_id) REFERENCES ingredient(id))'
] as $sql) $this->addSql($sql);
$names=['Tomate','Farine','Mozzarella','Poulet','Oignon','Huile','Carotte','Pomme de terre','Riz','Semoule','Œuf','Lait','Beurre','Chocolat','Sucre','Salade','Concombre','Citron','Thon','Bœuf','Poivron','Courgette','Aubergine','Ail','Persil','Coriandre','Olive','Champignon','Parmesan','Crème','Pâtes','Pain','Levure','Sel','Poivre','Cumin','Paprika','Gingembre','Cannelle','Lentilles','Pois chiches','Haricots','Pomme','Orange','Banane','Fraise','Yaourt','Miel','Noix','Amande'];
foreach($names as $i=>$name) $this->addSql('INSERT INTO ingredient(name,unit,stock,cost,minimum) VALUES (?, ?, 10000, ?, 1000)',[$name,'g', (string)(0.01+($i%7)*0.005)]);
$dishes=['Pizza Margherita','Pizza quatre fromages','Salade César','Salade marocaine','Tajine de poulet','Couscous','Pâtes carbonara','Burger','Soupe de légumes','Fondant au chocolat','Pizza thon','Omelette','Riz aux légumes','Tajine de bœuf','Salade de fruits','Pâtes tomate','Sandwich poulet','Soupe lentilles','Crêpe','Yaourt au miel'];
$recipes=[[1,2,3],[2,3,29,30],[4,16,29,32],[1,5,17],[4,5,8],[10,4,7,41],[31,11,30],[20,32,16],[7,8,5],[14,13,15,11],[2,19,1],[11,13],[9,7,21],[20,5,8],[43,44,45],[31,1,24],[32,4,16],[40,5,7],[2,11,12],[47,48]];
foreach($dishes as $i=>$name){$this->addSql('INSERT INTO dish(name,category,price) VALUES (?,?,?)',[$name,in_array($i,[2,3,8,17])?'Entrées':(in_array($i,[9,14,18,19])?'Desserts':'Plats'),35+($i%6)*10]);foreach($recipes[$i] as $j=>$ingredient)$this->addSql('INSERT INTO recipe_item VALUES (?,?,?)',[$i+1,$ingredient,$j===0?150:50]);}
}
public function down(Schema $schema):void {foreach(['stock_movement','reservation','order_item','customer_order','recipe_item','dish','ingredient'] as $t)$this->addSql('DROP TABLE '.$t);}
}
