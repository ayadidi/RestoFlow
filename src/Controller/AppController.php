<?php
namespace App\Controller;
use App\Service\StockService;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class AppController extends AbstractController {
#[Route('/login',name:'login')] public function login():Response{return $this->render('login.html.twig');}
#[Route('/logout',name:'logout')] public function logout():void{throw new \LogicException();}
#[Route('/',name:'home')] public function home(Connection $db):Response{if(!$this->isGranted('ROLE_MANAGER'))return $this->redirectToRoute($this->isGranted('ROLE_WAITER')?'orders':'kitchen');return $this->render('dashboard.html.twig',['kpi'=>$db->fetchAssociative("SELECT COALESCE(SUM(price*quantity),0) revenue, COALESCE(SUM(cost),0) cost, COUNT(DISTINCT order_id) orders, COALESCE(SUM(quantity),0) units FROM order_item WHERE status='SERVED'")]);}
#[Route('/commande',name:'orders')] public function orders(Connection $db):Response{return $this->render('orders.html.twig',['dishes'=>$db->fetchAllAssociative('SELECT d.*, COALESCE((SELECT MIN(FLOOR((i.stock-i.reserved)/r.quantity)) FROM recipe_item r JOIN ingredient i ON i.id=r.ingredient_id WHERE r.dish_id=d.id),0) available FROM dish d'),'lines'=>$this->lines($db)]);}
#[Route('/commande/add',name:'add',methods:['POST'])] public function add(Request $r,StockService $s):Response{$this->check($r);try{$s->order($r->request->getInt('table'),$r->request->getInt('dish'),$r->request->getInt('qty'),$r->request->getString('note'));}catch(\DomainException $e){$this->addFlash('error',$e->getMessage());}return $this->redirectToRoute('orders');}
#[Route('/cuisine',name:'kitchen')] public function kitchen(Connection $db):Response{return $this->render('kitchen.html.twig',['lines'=>$this->lines($db)]);}
#[Route('/ligne/{id}/{next}',name:'transition',methods:['POST'])] public function transition(int $id,string $next,Request $r,StockService $s):Response{$this->denyAccessUnlessGranted(in_array($next,['SERVED','CANCELLED'],true)?'ROLE_WAITER':'ROLE_KITCHEN');$this->check($r);try{$s->transition($id,$next,$this->getUser()->getUserIdentifier());}catch(\DomainException $e){$this->addFlash('error',$e->getMessage());}return $this->redirectToRoute(in_array($next,['SERVED','CANCELLED'],true)?'orders':'kitchen');}
#[Route('/gestion/stocks',name:'stocks')] public function stocks(Connection $db):Response{return $this->render('stocks.html.twig',['ingredients'=>$db->fetchAllAssociative('SELECT * FROM ingredient ORDER BY name'),'movements'=>$db->fetchAllAssociative('SELECT m.*,i.name FROM stock_movement m JOIN ingredient i ON i.id=m.ingredient_id ORDER BY m.id DESC LIMIT 100')]);}
#[Route('/gestion/movement',name:'movement',methods:['POST'])] public function movement(Request $r,StockService $s):Response{$this->check($r);try{$s->movement($r->request->getInt('ingredient'),$r->request->getString('qty'),$r->request->getString('type'),$this->getUser()->getUserIdentifier(),$r->request->getString('reason'));}catch(\DomainException $e){$this->addFlash('error',$e->getMessage());}return $this->redirectToRoute('stocks');}
private function check(Request $r):void{if(!$this->isCsrfTokenValid('action',$r->request->getString('_token')))throw $this->createAccessDeniedException();}
private function lines(Connection $db):array{return $db->fetchAllAssociative('SELECT l.*,d.name,o.table_number,o.created_at FROM order_item l JOIN dish d ON d.id=l.dish_id JOIN customer_order o ON o.id=l.order_id ORDER BY l.id DESC');}
}
