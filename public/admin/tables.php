<?php
// Whitelist of admin-manageable tables. Only these can be touched by the admin controller.
// type: text | textarea | number | bool | datetime | image | select | fk
return [
  'players' => ['label' => 'Players', 'title' => 'name', 'fields' => [
      'name' => ['text', 'Name', true, 64], 'rank_title' => ['text', 'Rank', false, 64],
      'bio' => ['textarea', 'Bio', false, 300], 'avatar' => ['image', 'Avatar'],
      'skin_name' => ['text', 'Minecraft username (skin)', false, 32],
      'sort_order' => ['number', 'Order'], 'is_published' => ['bool', 'Published']]],
  'streamers' => ['label' => 'Streamers', 'title' => 'name', 'fields' => [
      'name' => ['text', 'Name', true, 64], 'kick_channel' => ['text', 'Kick channel', true, 64],
      'bio' => ['textarea', 'Bio', false, 300], 'avatar' => ['image', 'Avatar'],
      'sort_order' => ['number', 'Order'], 'is_published' => ['bool', 'Published']]],
  'editors' => ['label' => 'Editors', 'title' => 'name', 'fields' => [
      'name' => ['text', 'Name', true, 64], 'specialty' => ['text', 'Specialty', false, 100],
      'bio' => ['textarea', 'Bio', false, 3000], 'avatar' => ['image', 'Avatar'],
      'links' => ['textarea', 'Links (JSON)', false, 2000],
      'sort_order' => ['number', 'Order'], 'is_published' => ['bool', 'Published']]],
  'news' => ['label' => 'News', 'title' => 'title', 'fields' => [
      'title' => ['text', 'Title', true, 190], 'summary' => ['text', 'Summary', false, 400],
      'body' => ['textarea', 'Body', false, 20000], 'image' => ['image', 'Image'],
      'published_at' => ['datetime', 'Publish date'], 'is_featured' => ['bool', 'Featured'],
      'is_published' => ['bool', 'Published']]],
  'events' => ['label' => 'Events', 'title' => 'title', 'fields' => [
      'title' => ['text', 'Title', true, 190], 'description' => ['textarea', 'Description', false, 5000],
      'image' => ['image', 'Image'], 'starts_at' => ['datetime', 'Starts at', true],
      'status' => ['select', 'Status', true, ['upcoming', 'live', 'finished', 'cancelled']],
      'is_published' => ['bool', 'Published']]],
  'gallery' => ['label' => 'Gallery', 'title' => 'caption', 'fields' => [
      'image' => ['image', 'Image', true], 'caption' => ['text', 'Caption', false, 190],
      'sort_order' => ['number', 'Order']]],
  'rule_sections' => ['label' => 'Rule sections', 'title' => 'title', 'fields' => [
      'title' => ['text', 'Section title', true, 150], 'sort_order' => ['number', 'Order'],
      'is_published' => ['bool', 'Published']]],
  'rules' => ['label' => 'Rules', 'title' => 'body', 'fields' => [
      'section_id' => ['fk', 'Section', true, 'rule_sections'], 'body' => ['textarea', 'Rule text', true, 1000],
      'sort_order' => ['number', 'Order']]],
  'faqs' => ['label' => 'FAQ', 'title' => 'question', 'fields' => [
      'question' => ['text', 'Question', true, 255], 'answer' => ['textarea', 'Answer', true, 3000],
      'sort_order' => ['number', 'Order'], 'is_published' => ['bool', 'Published']]],
  'announcements' => ['label' => 'Announcements', 'title' => 'message', 'fields' => [
      'message' => ['text', 'Message', true, 400], 'starts_at' => ['datetime', 'Show from'],
      'ends_at' => ['datetime', 'Show until'], 'is_active' => ['bool', 'Active']]],
];
