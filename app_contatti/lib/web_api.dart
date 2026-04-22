import 'dart:convert';

import 'package:http/http.dart' as http;

import 'models/contatto.dart';

const baseURL = 'http://bosco.altervista.org/index.php';

class WebApi {
  static Future<List<Contatto>?> getContatti() async {
    final url = Uri.parse('$baseURL?action=list');
    try {
      final response = await http.get(url);
      if (response.statusCode == 200) {
        final jsonResponse = jsonDecode(response.body);
        final jsonContatti = jsonResponse['data'] as List;
        return jsonContatti
            .map((el) => Contatto.fromJson(el))
            .toList();
      } else {
        return null;
      }
    } catch (ex) {
      return null;
    }
  }

  static Future<bool> deleteContatto(int id) async {
    final url = Uri.parse('$baseURL?action=delete&id=$id');
    try {
      final response = await http.delete(url);
      if (response.statusCode == 200) {
        return true;
      } else {
        return false;
      }
    } catch (ex) {
      return false;
    }
  }

  static Future<bool> updateContatto(Contatto contatto) async {
    try {
      final url = Uri.parse('$baseURL?action=update&id=${contatto.id}');
      final body = jsonEncode(contatto.toMap());
      final response = await http.put(url,
          headers: {'Content-Type': 'application/json'}, body: body);
      if (response.statusCode == 200) {
        return true;
      } else {
        return false;
      }
    } catch (ex) {
      return false;
    }
  }

  static Future<int> nuovoContatto(Contatto contatto) async {
    try {
      final url = Uri.parse('$baseURL?action=create');
      final body = jsonEncode(contatto.toMap());
      final response = await http.post(url,
          headers: {'Content-Type': 'application/json'}, body: body);
      if (response.statusCode == 201) {
        final json = jsonDecode(response.body);
        return json['id'] as int;
      } else {
        return -1;
      }
    } catch (ex) {
      return -1;
    }
  }
}
