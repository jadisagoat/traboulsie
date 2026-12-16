<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| First content of the page yoursite/planner ("Plan your project"): the visitor picks a type of project and a size, and gets
| a starting list of equipment. It fills the table site_planner the first time (control panel > Pages & texts > Project
| planner); after that the table is what the website shows. This file is only used when the table cannot be created.
|
|	'address of a sector page' => array(
|		array('Name of the group in English', 'in Arabic', array('Type of product | small | medium | large', ...)),
|	)
| Type of product: the name of a product of the catalogue without its number (with its number to show the photo of that model). The numbers are the suggested quantities
| for a small, a medium and a large project; 0 = shown, but not in the list until the visitor adds it.
*/
$config['planner'] = array(

	'restaurant' => array(
		array('Cold storage', 'التبريد والتخزين', array('Upright Fridge | 1 | 2 | 3', 'Counter Fridge | 1 | 1 | 2', 'Cold Room | 0 | 0 | 1', 'Ice Maker | 0 | 1 | 1', 'Storage Shelving | 1 | 2 | 3')),
		array('Preparation', 'التحضير', array('Stainless Steel Work Table | 1 | 2 | 3', 'Vegetable Cutter | 0 | 1 | 1', 'Potato Peeler | 0 | 0 | 1', 'Meat Mincer | 0 | 1 | 1', 'Hummus Machine 6 L | 0 | 0 | 0', 'Pizza Preparation Fridge | 0 | 0 | 0')),
		array('Cooking line', 'خط الطبخ', array('Gas Stove with Oven | 1 | 1 | 2', 'Gas Fryer | 1 | 2 | 2', 'Gas Griddle | 0 | 1 | 1', 'Charcoal Grill | 0 | 1 | 1', 'Gas Lava Rock Grill | 0 | 0 | 0', 'Shawarma Grill | 0 | 0 | 0', 'Gas Chicken Rotisserie (14 Spits) | 0 | 0 | 0', 'Double Deck Pizza Oven | 0 | 0 | 0', 'Kitchen Exhaust Hood | 1 | 1 | 2')),
		array('Service and display', 'الخدمة والعرض', array('Hot Food Showcase | 0 | 0 | 1', 'Salad Bar | 0 | 0 | 1', 'Plate Warmer | 0 | 0 | 1')),
		array('Washing', 'الغسيل', array('Stainless Steel Sink | 1 | 2 | 2', 'Commercial Dishwasher | 0 | 1 | 1')),
	),

	'broasted-chicken' => array(
		array('Frying and cooking', 'القلي والطبخ', array('Broasted Pressure Fryer | 1 | 2 | 3', 'Gas Fryer | 1 | 1 | 2', 'Gas Chicken Rotisserie (14 Spits) | 0 | 0 | 0', 'Gas Griddle | 0 | 0 | 1', 'Contact Grill | 0 | 0 | 1', 'Kitchen Exhaust Hood | 1 | 1 | 1')),
		array('Counter and display', 'الكاونتر والعرض', array('Hot Food Showcase | 1 | 1 | 2', 'Beverage Bar Fridge | 0 | 1 | 1', 'Cold Drink Dispenser | 0 | 1 | 1', 'Ice Maker | 0 | 0 | 1')),
		array('Cold storage', 'التبريد والتخزين', array('Upright Fridge | 1 | 2 | 2', 'Counter Fridge | 0 | 1 | 1', 'Cold Room | 0 | 0 | 1', 'Storage Shelving | 1 | 1 | 2')),
		array('Preparation and washing', 'التحضير والغسيل', array('Stainless Steel Work Table | 1 | 2 | 2', 'Potato Peeler | 0 | 1 | 1', 'Vegetable Cutter | 0 | 0 | 1', 'Stainless Steel Sink | 1 | 1 | 2')),
	),

	'hotel' => array(
		array('Cold storage', 'التبريد والتخزين', array('Cold Room | 0 | 1 | 2', 'Upright Fridge | 2 | 3 | 4', 'Counter Fridge | 1 | 2 | 3', 'Ice Maker | 1 | 1 | 2', 'Storage Shelving | 1 | 2 | 4')),
		array('Preparation', 'التحضير', array('Stainless Steel Work Table | 2 | 3 | 4', 'Vegetable Cutter | 1 | 1 | 1', 'Meat Slicer | 1 | 1 | 1', 'Planetary Mixer | 0 | 1 | 1')),
		array('Cooking line', 'خط الطبخ', array('Complete Cooking Line | 1 | 1 | 1', 'Convection Oven | 1 | 1 | 2', 'Salamander Grill | 0 | 1 | 1', 'Kitchen Exhaust Hood | 1 | 1 | 2')),
		array('Buffet and service', 'البوفيه والخدمة', array('Salad Bar | 1 | 1 | 2', 'Hot Food Showcase | 0 | 1 | 1', 'Plate Warmer | 0 | 1 | 2', 'Stainless Steel Gastronorm Pans | 1 | 1 | 1', 'Stainless Steel Service Trolley | 1 | 2 | 4', 'Espresso Coffee Machine | 1 | 1 | 2', 'Beverage Bar Fridge | 1 | 1 | 2')),
		array('Washing', 'الغسيل', array('Commercial Dishwasher | 1 | 1 | 2', 'Stainless Steel Sink | 1 | 2 | 3')),
	),

	'supermarket' => array(
		array('Refrigerated display', 'التبريد والعرض', array('Showcase Fridge | 2 | 4 | 6', 'Open Chiller | 0 | 1 | 2', 'Sliding Doors Fridge | 1 | 1 | 2', 'Ice Cream Display Freezer | 0 | 1 | 1')),
		array('Cheese, deli and meat counter', 'قسم الأجبان واللحوم', array('Cheese Display Fridge | 1 | 1 | 2', 'Meat Display Fridge | 0 | 1 | 2', 'Meat Slicer | 1 | 1 | 2', 'Meat Mincer | 0 | 1 | 1', 'Electronic Scale 260 | 1 | 2 | 3')),
		array('Storage', 'التخزين', array('Cold Room | 0 | 1 | 2', 'Upright Fridge | 0 | 1 | 1', 'Storage Shelving | 2 | 4 | 6')),
		array('Packing and shopping', 'التغليف والتسوّق', array('Impulse Bag Sealer | 1 | 1 | 2', 'Vacuum Packing Machine | 0 | 1 | 1', 'Shopping Trolley | 0 | 10 | 20', 'Insect Killer | 1 | 1 | 2')),
	),

	'butchery' => array(
		array('Display and cold storage', 'العرض والتبريد', array('Meat Display Fridge | 1 | 1 | 2', 'Upright Fridge | 1 | 1 | 2', 'Cold Room | 0 | 1 | 1')),
		array('Cutting and mincing', 'التقطيع والفرم', array('Meat Mincer | 1 | 1 | 2', 'Bone Saw | 0 | 1 | 1', 'Meat Slicer | 0 | 1 | 1', 'Meat Tenderizer | 0 | 0 | 1', 'Professional Knives | 1 | 1 | 1')),
		array('Prepared meat', 'تحضير المصنّعات', array('Cutter Mixer | 0 | 0 | 1', 'Kibbeh Machine | 0 | 1 | 1', 'Sausage Filler | 0 | 1 | 1', 'Manual Hamburger Press | 1 | 1 | 1')),
		array('Weighing, packing and hygiene', 'الوزن والتغليف والنظافة', array('Electronic Scale 260 | 1 | 1 | 2', 'Vacuum Packing Machine | 0 | 1 | 1', 'Insect Killer | 1 | 1 | 2', 'Stainless Steel Work Table | 1 | 1 | 2', 'Stainless Steel Sink | 1 | 1 | 2')),
	),

	'bakery' => array(
		array('Dough', 'العجين', array('Spiral Dough Mixer | 1 | 1 | 2', 'Planetary Mixer | 0 | 1 | 2', 'Dough Sheeter | 0 | 1 | 1', 'Pizza Dough Roller | 0 | 0 | 0', 'Croissant Dough Cutter | 0 | 0 | 1')),
		array('Baking', 'الخَبز', array('Lahm Bi Ajeen Oven | 1 | 1 | 1', 'Convection Oven | 0 | 1 | 2', 'Single Deck Pizza Oven | 0 | 0 | 0', 'Double Deck Pizza Oven | 0 | 0 | 1', 'Kitchen Exhaust Hood | 1 | 1 | 1')),
		array('Display', 'العرض', array('Cake Display Fridge | 0 | 1 | 2', 'Showcase Fridge | 1 | 1 | 2')),
		array('Work and storage', 'العمل والتخزين', array('Stainless Steel Work Table | 1 | 2 | 3', 'Upright Fridge | 1 | 1 | 2', 'Bread Slicer | 0 | 1 | 1', 'Electronic Scale 260 | 1 | 1 | 1', 'Storage Shelving | 1 | 2 | 3', 'Stainless Steel Sink | 1 | 1 | 2')),
	),

	'coffee-shop' => array(
		array('Coffee and drinks', 'القهوة والمشروبات', array('Espresso Coffee Machine | 1 | 1 | 2', 'Electric Orange Juicer | 1 | 1 | 1', 'Carrot Juicer | 0 | 1 | 1', 'Milkshake Machine | 0 | 1 | 1', 'Slush Machine | 0 | 1 | 1', 'Cold Drink Dispenser | 0 | 0 | 1', 'Ice Maker | 1 | 1 | 1')),
		array('Sweet and ice cream', 'الحلو والبوظة', array('Waffle Machine | 1 | 1 | 1', 'Crepe Machine | 0 | 1 | 1', 'Soft Ice Cream Machine | 0 | 0 | 1', 'Ice Cream Display Freezer | 0 | 0 | 1', 'Popcorn Machine | 0 | 0 | 0', 'Cotton Candy Machine | 0 | 0 | 0')),
		array('Snacks', 'السناك', array('Contact Grill | 1 | 1 | 1', 'Double Contact Grill | 0 | 0 | 1', 'Hot Dog Roller | 0 | 0 | 0')),
		array('Refrigeration and counter', 'التبريد والكاونتر', array('Beverage Bar Fridge | 1 | 1 | 2', 'Cake Display Fridge | 0 | 1 | 1', 'Counter Fridge | 1 | 1 | 2', 'Stainless Steel Sink | 1 | 1 | 1', 'Commercial Dishwasher | 0 | 0 | 1')),
	),

	'hospital-kitchen' => array(
		array('Cold storage', 'التبريد والتخزين', array('Cold Room | 1 | 1 | 2', 'Upright Fridge | 1 | 2 | 4', 'Storage Shelving | 2 | 3 | 5', 'Polycarbonate Storage Pans | 1 | 1 | 1')),
		array('Preparation', 'التحضير', array('Stainless Steel Work Table | 2 | 3 | 5', 'Vegetable Cutter | 1 | 1 | 1', 'Potato Peeler | 0 | 1 | 1', 'Meat Mincer | 0 | 1 | 1')),
		array('Cooking line', 'خط الطبخ', array('Complete Cooking Line | 1 | 1 | 1', 'Convection Oven | 1 | 1 | 2', 'Kitchen Exhaust Hood | 1 | 1 | 2')),
		array('Meal distribution', 'توزيع الوجبات', array('Stainless Steel Service Trolley | 2 | 4 | 6', 'Plate Warmer | 1 | 1 | 2', 'Stainless Steel Gastronorm Pans | 1 | 1 | 1', 'Stainless Steel Cupboard | 1 | 2 | 3')),
		array('Washing', 'الغسيل', array('Commercial Dishwasher | 1 | 1 | 2', 'Stainless Steel Sink | 1 | 2 | 3')),
		array('Hospital refrigeration', 'تبريد خاص بالمستشفيات', array('Morgue Fridge (Two Bodies) | 0 | 0 | 0', 'Morgue Fridge (One Body) | 0 | 0 | 0')),
	),
);
