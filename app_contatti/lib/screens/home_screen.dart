import 'dart:math';

import 'package:app_contatti/web_api.dart';
import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';

import '../models/contatto.dart';
import 'dettagli.dart';

class HomeScreen extends StatefulWidget{
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen>{
  bool isDowloading = false;
  bool isError = false;
  List<Contatto> listContatti = [];
 
  void dowloadContatti() async{
    setState(() {
      isDowloading = true;
      isError = false;
    });

    final contattiDalServer = await WebApi.getContatti();

    setState(() {
      isDowloading = false;
      if(contattiDalServer != null){
        listContatti = contattiDalServer;
      }else{
        isError = true;
      }
    });
  }

  @override
  void initState(){
    dowloadContatti();
    super.initState();
  }
  
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Contatti'),
        backgroundColor: Colors.green,
      ),
      body: Padding(
        padding: const EdgeInsets.only(bottom: 80.0),
        child: _makeBody(),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async{
          var nuovoContatto = await Navigator.of(context)
            .push(MaterialPageRoute<Contatto>(builder: (context){
              return DettagliScreen();
            }));

            if(nuovoContatto != null){
              final idNuovoContatto = await WebApi.nuovoContatto(nuovoContatto);
              if(idNuovoContatto != -1){
                listContatti.insert(
                  0,
                  Contatto(
                      id: idNuovoContatto,
                      cognome: nuovoContatto.cognome,
                      nome: nuovoContatto.nome,
                      telefono: nuovoContatto.telefono));
                  setState(() {});
              } else {
                await showDialog(
                  context: context,
                  builder: (_){
                    return AlertDialog(
                      title: Text('Errore'),
                      content: Text('Si e verificato un problema nell\'aggiunta del contatto'),
                      actions: [
                        TextButton(
                          onPressed: (){
                            Navigator.of(context).pop();
                          }, 
                          child: Text('OK'))
                      ],
                    );
                  });
              }
            }
        },
        child: Text('+'),
      ));
  }
 
  Widget _makeBody(){
    if(isDowloading){
      return const Center(child: CircularProgressIndicator());
    }

    if(isError){
      return Text('ERRORE');
    }

    return ListView.builder(
      itemCount: listContatti.length,
      itemBuilder: (context, index){
        final contatto = listContatti[index];
        return ListTile(
          onTap: () async{
            final contattoAggiornato = await Navigator.of(context)
                .push(MaterialPageRoute(builder: (context){
              return DettagliScreen(contatto: contatto);
            }));
            if(contattoAggiornato != null){
              if(contattoAggiornato.cognome != contatto.cognome || 
                  contattoAggiornato.nome != contatto.nome || 
                  contattoAggiornato.telefono != contatto.telefono){
                final risultato = 
                    await WebApi.updateContatto(contattoAggiornato);
                if(risultato){
                  listContatti.removeAt(index);
                  listContatti.insert(index, contattoAggiornato);
                  setState(() {});
                } else{
                  await showDialog(
                      context: context,
                      builder: (_){
                        return AlertDialog(
                          title: Text('Errore'),
                          content: Text(
                            'Si è verificato un problema nell\'aggiornamento del contatto'),
                          actions: [
                            TextButton(
                                onPressed: (){
                                  Navigator.of(context).pop();
                                }, 
                                child: Text('OK'))
                          ],
                        );
                      });
                }
              }
            }
          },
          onLongPress: () async{
            final conferma = await showDialog<bool>(
                context: context,
                builder: (context){
                  return AlertDialog(
                    title: Text('Sei sicuro?'),
                    content: Text('Il contatto verrà cancellato definitivamente'),
                    actions: [
                      TextButton(
                          onPressed: (){
                            Navigator.of(context).pop(true);
                          },
                          child: Text('Conferma')),
                      TextButton(
                          onPressed: (){
                            Navigator.of(context).pop(false);
                          },
                          child: Text('Annulla')),
                    ],
                  );
                });
            if(conferma!){
              final risultato = await WebApi.deleteContatto(contatto.id);
              if(risultato){
                listContatti.removeAt(index);
                setState(() {});
              }
            }
          },
          leading: CircleAvatar(
            radius: 20,
            backgroundColor: Color(0xFF000000 | (Random().nextInt(0xFFFFFF))),
            child: Text(
              (contatto.nome.substring(0, 1)+contatto.cognome.substring(0, 1)),
              style: TextStyle(fontSize: 20, color: Colors.white),
            ),
          ),
          title: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                '${contatto.cognome} ${contatto.nome}',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.w900),
              ),
              Text(contatto.telefono),
            ],
          ),
          trailing: IconButton(
            onPressed: (){
              _makePhoneCall(contatto.telefono);
            },
            icon: Icon(Icons.call),
          ));
      },
    );
  }

  Future<void> _makePhoneCall(String phoneNumber)async{
    final Uri launchUri = Uri(
      scheme: 'tel',
      path: phoneNumber,
    );
    await launchUrl(launchUri);
  }
}