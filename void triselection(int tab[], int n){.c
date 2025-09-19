void triselection(int tab[], int n){
    int i,j,temp,min;
    for(i=0;i<n-1;i++){
        min=i;
        for(j=i+1;j<n;j++){
            min=j;
        }
        temp=tab[i];
        tab[i]=tab[min];
        tab[min]=temp;
    }
}

void affichertableau(int tab[], int n){
    int i;
    for(i=0;i<n;i++){
        printf("%d", tab[i]);
    }
}

int main(){
    int tab[]={5,4,7,9,0};
    int n=5;
    printf("tableau avant le tri:");
    affichertableau("tab,n");
    triselection(tab,n);
    printf("tableau apres le tri:");

return 0;
}
